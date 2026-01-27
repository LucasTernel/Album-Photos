<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ["titre", "user_id", "creation", "cover_image"];

    public $timestamps = false;

    public function photos(){
        return $this -> hasMany(Photo::Class, "album_id");
    }

    public function user(){
        return $this -> belongsTo(User::Class, "user_id");
    }
    
    public function getCoverUrlAttribute()
{
    // 1. Si la colonne est vide, on retourne une image par défaut
    if (empty($this->cover_image)) {
        return asset('images/default-cover.jpg'); // Optionnel
    }

    // 2. Si c'est un lien externe (commence par http), on le retourne tel quel
    if (Str::startsWith($this->cover_image, ['http://', 'https://'])) {
        return $this->cover_image;
    }

    // 3. Sinon, c'est un fichier local, on l'enveloppe dans asset() pour avoir le bon lien
    return asset($this->cover_image);
}

public function notes(){
        return $this->belongsToMany(Photo::class, "notes", "user_id", "photo_id")-> withPivot('note');
    }

public function moyenne(){
        return $this->notes()->avg('note');
    }

}

// @php  
//                 $moyennesDesPhotos = $album->photos->map(function($photo) {
//                     return $photo->moyenne();
//                 })->filter(); 

//                 // Si la collection n'est pas vide, on calcule la moyenne, sinon 0
//                 $moyenneAlbum = $moyennesDesPhotos->isNotEmpty() ? $moyennesDesPhotos->avg() : 0;
                
//                 // On arrondit pour l'affichage des étoiles
//                 $noteArrondie = round($moyenneAlbum);
//         @endphp