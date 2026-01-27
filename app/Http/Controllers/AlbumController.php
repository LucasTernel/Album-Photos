<?php

namespace App\Http\Controllers;
use App\Models\Tag;
use App\Models\User;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {

    $query = Album::with(['photos.notes']) ->withCount('photos');   

    
    $query->select('albums.*')
          ->selectSub(function ($q) {
              $q->from('photos')->join('notes', 'photos.id', '=', 'notes.photo_id')->whereColumn('photos.album_id', 'albums.id') ->selectRaw('COALESCE(AVG(notes.note), 0)');
          }, 'note_globale');

    if ($request->has('sort')) {
        switch ($request->sort) {
            case 'rating_desc':
                // Meilleure note (5 -> 0)
                $query->orderByDesc('note_globale'); 
                break;
                
            case 'rating_asc':
                // Moins bien notés (0 -> 5)
                $query->orderBy('note_globale', 'asc'); 
                break;

            case 'date_asc':
                $query->orderBy('creation', 'asc');
                break;
                
            case 'name_asc':
                $query->orderBy('titre', 'asc');
                break;
                
            default: // Par défaut : date décroissante
                $query->orderBy('creation', 'desc');
                break;
        }
    } else {
        $query->orderBy('creation', 'desc');
    }

    $albums = $query->paginate(12);

    return view('albums.index', compact('albums'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ("albums.create_album");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
        'titre' => 'required|min:2',
        'cover_file' => 'nullable|image|max:2048',
        'cover_url' => 'nullable|url',
        'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048' 
    ]);

    $cheminCover = null;
    if ($request->hasFile('cover_file')) {
        $path = $request->file('cover_file')->store('uploads/albums', 'public');
        $cheminCover = 'storage/' . $path;
    } elseif ($request->filled('cover_url')) {
        $cheminCover = $request->input('cover_url');
    }

    $album = \App\Models\Album::create([
        "titre" => $request->input('titre'),
        "creation" => now(),
        "user_id" => Auth::id(),
        "cover_image" => $cheminCover
    ]);

    if ($request->hasFile('photos')) {
        
        foreach ($request->file('photos') as $photoFile) {
            
            $path = $photoFile->store('uploads/photos', 'public');
            
            \App\Models\Photo::create([
                'album_id' => $album->id, 
                'titre' => $photoFile->getClientOriginalName(), 
                'url' => 'storage/' . $path,
            ]);
        }
    }

    return redirect("/home")->with('success', 'Album et photos ajoutés !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $album = Album::with(['photos.notes', 'user'])->findOrFail($id);

    return view('albums.details_album', compact('album'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $album = \App\Models\Album::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        return view('albums.edit_album', compact('album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $album = \App\Models\Album::findOrFail($id);

        if ($album->user_id != Auth::id()) {
            abort(403);
        }
        $request->validate([
            'titre' => 'required|min:2',
            'cover_file' => 'nullable|image|max:2048',
            'photos.*' => 'image|max:2048'
        ]);
        $album->titre = $request->input('titre');

        if ($request->hasFile('cover_file')) {
            $path = $request->file('cover_file')->store('uploads/albums', 'public');
            $album->cover_image = 'storage/' . $path;
        } elseif ($request->filled('cover_url')) {
            $album->cover_image = $request->input('cover_url');
        }
        $album->save();
        if ($request->has('delete_photos')) {
            $photosToDelete = \App\Models\Photo::whereIn('id', $request->delete_photos)
                                                ->where('album_id', $album->id)
                                                ->get();
                                                
            foreach ($photosToDelete as $photo) {
                $photo->delete();
            }
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photoFile) {
                $path = $photoFile->store('uploads/photos', 'public');
                \App\Models\Photo::create([
                    'album_id' => $album->id,
                    'titre' => $photoFile->getClientOriginalName(),
                    'url' => 'storage/' . $path,
                ]);
            }
        }

        return redirect('/home')->with('success', 'Album mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Album::destroy($id);
        $photos = Photo::where('album_id', $id)->get();
        foreach ($photos as $photo) {
            $photo->delete();
        }
        return redirect('/home')->with('success', 'Album supprimé avec succès !');
    }
}
