<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\User;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PhotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $photos = Photo::with(['album.user'])->latest()->paginate(24);

    return view('photos.index', compact('photos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $albums = Album::where('user_id', Auth::id())->orderBy('creation', 'desc')->get();

        if ($albums->isEmpty()) {
            return redirect()->route('create_album')->with('error', 'Vous devez créer un album avant d\'ajouter des photos.');
        }

        $selectedAlbumId = $request->query('album_id');

        return view('photos.add_photo', compact('albums', 'selectedAlbumId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'photos' => 'required', 
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $album = Album::findOrFail($request->album_id);
        if ($album->user_id !== Auth::id()) {
            return abort(403); // Interdit
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                $file->move(public_path('photos'), $filename);

                $photo = new Photo();
                $photo->titre = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); 
                $photo->url = 'photos/' . $filename; // Chemin relatif
                $photo->album_id = $album->id;
                $photo->note = 0; 
                $photo->save();
            }
        }

        return redirect()->route('albums.show', $album->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $photo = Photo::with(['album.user'])->findOrFail($id);

        return view('photos.show', compact('photo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
        $photo = \App\Models\Photo::findOrFail($id);
        
        if ($photo->album->user_id != Auth::id()) {
            abort(403);
        }
        $photo->delete();

        return back()->with('success', 'Photo supprimée');
    }

    public function saveNote(Request $request, $id) {    
    // 1. On charge la photo et l'album (Une seule fois, pas besoin de le faire deux fois)
    $photo = Photo::with('album')->findOrFail($id);

    // 2. On vérifie que l'utilisateur n'est PAS le propriétaire
    if(Auth::id() == $photo->album->user_id) {
        return back()->with('error', 'Vous ne pouvez pas noter vos propres photos.'); 
    }

    // 3. Validation
    $request->validate([
        'note' => 'required|numeric|min:1|max:5'
    ]);

    // 4. SAUVEGARDE INTELLIGENTE
    // attach() créait des doublons.
    // syncWithoutDetaching() fait deux choses :
    // - Si la note n'existe pas : il la crée.
    // - Si la note existe déjà : il la met à jour avec la nouvelle valeur.
    $photo->notes()->syncWithoutDetaching([
        Auth::id() => ['note' => $request->note]
    ]);

    // 5. Redirection
    return redirect()
        ->route('albums.show', $photo->album_id)
        ->with('success', 'Votre note a été prise en compte.');
}
}
