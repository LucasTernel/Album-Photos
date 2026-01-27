<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'titre', 
        'url', 
        'album_id' // <--- Il manquait celui-ci !
    ];

    public function album() {
        return $this->belongsTo(Album::class, "album_id");
    }

    public function tags() {
        return $this->belongsToMany(Tag::class,"possede_tag", "photo_id","tag_id");
    }

    public function notes(){
        return $this->belongsToMany(User::class, "notes", "photo_id", "user_id")-> withPivot('note');
    }

    public function moyenne(){
        return $this->notes()->avg('note');
    } 
}
