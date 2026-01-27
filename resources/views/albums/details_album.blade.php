@extends("template")

@section("content")

{{-- 1. CALCUL PRÉALABLE : MOYENNE DE L'ALBUM --}}
@php
    // On parcourt chaque photo de l'album
    // Pour chaque photo, on calcule sa moyenne personnelle. Si elle n'a pas de note, on compte 0.
    $moyennesDesPhotos = $album->photos->map(function ($photo) {
        // Calcul de la moyenne de CETTE photo via la table pivot
        $avg = $photo->notes->avg('pivot.note');
        
        // Si la photo n'a pas de note, elle vaut 0 (pour faire 5 + 0 + 0)
        return $avg ?? 0;
    });

    // Ensuite, on fait la moyenne de ces résultats
    // Ex: Si on a [5, 0, 0], avg() fera (5+0+0)/3 = 1.66
    if ($moyennesDesPhotos->count() > 0) {
        $moyenneAlbum = $moyennesDesPhotos->avg();
    } else {
        $moyenneAlbum = 0;
    }

    // Arrondi pour l'affichage des étoiles
    $noteArrondie = round($moyenneAlbum);
@endphp

<div class="main-inner">

    {{-- Fil d'ariane --}}
    <div style="margin-bottom: 20px;">
        <a href="{{ route('albums.index') }}" class="link-soft">← Retour aux albums</a>
    </div>

    {{-- EN-TÊTE DE L'ALBUM --}}
    <div class="section-header" style="align-items: flex-end; padding-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 40px;">
        
        <div style="flex: 1;">
            <div class="tag-hero" style="margin-bottom: 10px;">
                <div class="tag-hero-badge">📂</div>
                <span class="tag-hero-text">Album</span>
            </div>
            
            <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 10px;">
                {{ $album->titre }}
            </h1>

            <div style="display: flex; gap: 20px; color: var(--text-soft); font-size: 0.95rem; margin-bottom: 20px;">
                <span>🗓 {{ \Carbon\Carbon::parse($album->creation)->format('d F Y') }}</span>
                <span>📷 {{ $album->photos->count() }} photos</span>
                <span>👤 Par {{ $album->user->name ?? 'Utilisateur' }}</span>
            </div>

            {{-- ACTIONS (Propriétaire uniquement) --}}
            @if(Auth::id() == $album->user_id)
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('photos.create', ['album_id' => $album->id]) }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.9rem;">
                        <span class="btn-icon">+</span> Ajouter photo
                    </a>

                    <a href="{{ route('albums.edit', $album->id) }}" class="btn btn-outlined" style="padding: 8px 16px; font-size: 0.9rem;">
                        ✏️ Modifier
                    </a>

                    <form action="{{ route('albums.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Supprimer cet album et toutes ses photos ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outlined" style="padding: 8px 12px; font-size: 0.9rem; border-color: #ef4444; color: #ef4444;">
                            🗑️
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- NOTE MOYENNE DE L'ALBUM --}}
        <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--text-soft); margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px;">
                Note Album
            </div>
            
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                {{-- Affichage du chiffre (ex: 1.7) --}}
                <span style="font-size: 2.5rem; font-weight: 700; color: white; line-height: 1;">
                    {{ number_format($moyenneAlbum, 1) }}
                </span>

                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <div style="font-size: 1.2rem; line-height: 1;">
                        @for($i = 1; $i <= 5; $i++)
                            <span style="color: {{ $i <= $noteArrondie ? '#fbbf24' : 'rgba(255,255,255,0.2)' }};">★</span>
                        @endfor
                    </div>
                    <span style="font-size: 0.75rem; color: var(--text-soft); margin-top: 4px;">sur 5</span>
                </div>
            </div>
        </div>
    </div>

    {{-- GRILLE DES PHOTOS --}}
    <div class="photos-grid">
    @forelse($album->photos as $photo)
        @php
            // Calcul de la moyenne pour CETTE photo spécifique via le Pivot
            // Si pas de vote, avg() renvoie null, on affichera 0
            $moyennePhoto = $photo->notes->avg('pivot.note');
        @endphp
        
        <a href="{{ route('photos.show', $photo->id) }}" class="photo-card" style="text-decoration: none; color: inherit; display: block;">
            <div class="photo-thumb">
                <img src="{{ asset($photo->url) }}" 
                     alt="{{ $photo->titre }}" 
                     class="photo-img" 
                     loading="lazy">

                {{-- Note individuelle de la photo --}}
                <div style="position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.8); backdrop-filter: blur(4px); padding: 4px 8px; border-radius: 6px; display: flex; align-items: center; gap: 4px; color: white; font-weight: 600; font-size: 0.85rem; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                    <span style="color: #fbbf24;">★</span> {{ number_format($moyennePhoto ?? 0, 1) }}
                </div>
            </div>

            <div class="photo-info">
                <h3 class="photo-title">{{ $photo->titre }}</h3>
            </div>
        </a>
    @empty
        <div class="photo-empty">
            <p class="photo-empty-title">Cet album est vide.</p>
            
            @if(Auth::id() == $album->user_id)
                <p>Ajoutez des photos pour commencer à calculer la note moyenne.</p>
                <div style="margin-top: 20px;">
                    <a href="{{ route('create_photo', ['album_id' => $album->id]) }}" class="btn btn-primary">Ajouter une photo</a>
                </div>
            @else
                <p>L'auteur n'a pas encore ajouté de photos.</p>
            @endif
        </div>
    @endforelse
    </div>

</div>
@endsection