<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::resource('photos', PhotoController::class);
Route::resource('albums', AlbumController::class);


Route::get('/', [MyController::class, 'index'])->name('/');

Route::get('/photos', [MyController::class, 'photos_index'])->name('photos.index');

Route::get('photos-show', [MyController::class, 'storePhoto'])->name('photos.show');


Route::get('/home', [MyController::class, 'dashboard'])->name('home')->middleware(['auth', 'verified']);

Route::get('/liste_albums', [MyController::class, 'liste_album_user'])->name('liste_albums')->middleware(['auth']);

Route::get('/album/{id}/edit', [AlbumController::class, 'edit'])->name('edit_album')->middleware(['auth']);

Route::post('/album/{id}', [AlbumController::class, 'update'])->name('update_album')->middleware(['auth']);

Route::get('/albums/{id}', [MyController::class, 'show'])->name('albums.show');
Route::get('/photo/{id}', [PhotoController::class, 'show'])->name('photos.show');


Route::post('/photo/delete/{id}', [PhotoController::class, 'destroy'])->name('delete_photo')->middleware(['auth']);
Route::post('/album/delete/{id}', [MyController::class, 'delete_album'])->name('delete_album')->middleware(['auth']);

Route::post('/photos/store', [MyController::class, 'store_photo'])->name('store_photo');

Route::get('/contact', [MyController::class, 'contact'])->name('contact');

Route::post('/photos/{id}/note', [App\Http\Controllers\PhotoController::class, 'saveNote'])->name('photos.save_note');


// Pages Supprimées ( Ancienne méthodes)

// Route::get('album-show', [MyController::class, 'storeAlbum'])->name('albums.show');
// Route::get('/albums', [MyController::class, 'albums_index'])->name('albums.index');
//Route::get('/photos/create', [MyController::class, 'create_photo'])->name('create_photo');
// Route::get('/create_album', [MyController::class, 'create_album'])->name('create_album')->middleware(['auth']);
// Route::post('/store_album', [MyController::class, 'store_album'])->name('store_album')->middleware(['auth']);