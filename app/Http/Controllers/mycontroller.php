<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\User;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MyController extends Controller
{


public function index() {
        
        // 1. Récupérer les albums avec :
        //    - La note moyenne de l'album (Calculée via les photos)
        //    - Le nombre de photos
        //    - Les photos elles-mêmes (triées par leur propre note)
        $albums = Album::select('albums.*') // Important : on sélectionne d'abord toutes les colonnes de l'album
            ->selectSub(function ($q) {
                $q->from('notes')
                  ->join('photos', 'notes.photo_id', '=', 'photos.id') // On rejoint les photos pour faire le lien avec l'album
                  ->whereColumn('photos.album_id', 'albums.id')
                  ->selectRaw('avg(notes.note)');
            }, 'note') // On stocke le résultat dans l'attribut virtuel 'note'
            ->withCount('photos')
            ->with(['photos' => function ($query) {
                // ASTUCE : On injecte une colonne virtuelle 'moyenne_note' pour trier les photos affichées
                $query->select('photos.*')
                      ->selectSub(function ($q) {
                          $q->from('notes')
                            ->selectRaw('avg(note)')
                            ->whereColumn('notes.photo_id', 'photos.id');
                      }, 'moyenne_note')
                      ->orderByDesc('moyenne_note');
            }])
            ->orderBy('creation', 'desc')
            ->take(6)
            ->get();

        // 2. Récupérer le TOP des photos (Toutes albums confondus)
        // Même technique : on ajoute la colonne virtuelle pour pouvoir trier
        $topPhotos = Photo::with('album')
            ->select('photos.*') // Important pour ne pas écraser les données
            ->selectSub(function ($q) {
                $q->from('notes')
                  ->selectRaw('avg(note)')
                  ->whereColumn('notes.photo_id', 'photos.id');
            }, 'moyenne_note')
            ->orderByDesc('moyenne_note') // Le tri fonctionne maintenant !
            ->take(8)
            ->get();

        return view('index', [
            'albums'    => $albums,
            'topPhotos' => $topPhotos,
            'photos'    => $topPhotos // Si utilisé ailleurs
        ]);
}
public function contact(){
    return view('contact');
}

public function login(){
    return view('login');
}

public function dashboard(){
    $id = Auth::id();

    $albums = Album::where('user_id', $id)
        ->withCount('photos') 
        ->orderBy('creation', 'desc')
        ->get();


    $photos = Photo::whereHas('album', function ($query) use ($id) {
    $query->where('user_id', $id);
    });

    $albums_count = $albums->count();

    $photos_count = $photos->count();

    return view('dashboard', compact('albums', 'albums_count', 'photos', 'photos_count'));
}

public function liste_album_user(){
    $id = Auth::id();

    $albums = Album::where('user_id', $id)
        ->withCount('photos') 
        ->orderBy('creation', 'desc')
            ->paginate(12);

        return view('albums.liste_album_user', compact('albums'));
}

}
