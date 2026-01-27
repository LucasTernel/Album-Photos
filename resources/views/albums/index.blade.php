@extends("template")

@section("content")
<div class="main-inner">
    
    <div class="section-header">
        
        <div class="header-content">
            <div class="tag-hero">
                <div class="tag-hero-badge">📂</div>
                <span class="tag-hero-text">Bibliothèque</span>
            </div>
            <h1 class="hero-title">
                Tous les <span>Albums</span>
            </h1>
        </div>

        <div class="header-actions">
            <form method="GET" action="{{ route('albums.index') }}">
                
                <div class="select-wrapper">
                    <select name="sort" onchange="this.form.submit()" class="btn btn-outlined select-custom">
                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>📅 Plus récents</option>
                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>📅 Plus anciens</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>🔤 Nom (A-Z)</option>
                        <option value="rating_desc" {{ request('sort') == 'rating_desc' ? 'selected' : '' }}>★ Meilleure note</option>
                        <option value="rating_asc" {{ request('sort') == 'rating_asc' ? 'selected' : '' }}>★ Moins bien notés</option>
                    </select>

                    <div class="select-icon">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </div>
                </div>

                <a href="{{ route('albums.create') }}" class="btn btn-primary">
                    <span class="btn-icon">+</span> Nouveau
                </a>
            </form>
        </div>
    </div>

    <div class="albums-grid">
        @forelse($albums as $album)
        
            {{-- CALCUL DE LA MOYENNE (Logique Pivot) --}}
            @php
                // 1. On récupère toutes les notes via le pivot
                // (Assurez-vous d'avoir mis with('photos.notes') dans le controller)
                $notesAlbum = $album->photos->flatMap->notes->pluck('pivot.note');
                
                // 2. Calcul
                if ($notesAlbum->count() > 0) {
                    $moyenne = $notesAlbum->avg();
                } else {
                    $moyenne = 0;
                }
            @endphp

            <a href="{{ route('albums.show', $album) }}" class="card">
                
                <div class="card-thumb">
                    {{-- Utilisation de asset() pour les images --}}
                    <img src="{{ asset($album->cover_image) }}" alt="{{ $album->titre }}" loading="lazy">

                    {{-- Badge Note DYNAMIQUE --}}
                    <div class="card-rating-badge">
                        <span class="star-icon">★</span> 
                        {{-- On affiche la variable calculée au dessus --}}
                        <span>{{ number_format($moyenne, 1) }}</span>
                    </div>

                    <span class="card-tag">{{ $album->photos_count }} photos</span>
                </div>

                <div style="padding: 6px 4px 2px;">
                    <h3 class="card-title">{{ $album->titre }}</h3>
                    
                    <div class="card-meta" style="margin-top: 10px;">
                        <span class="badge-soft">
                            {{ \Carbon\Carbon::parse($album->creation)->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3 class="empty-title">Aucun album trouvé</h3>
                <p class="empty-text">Utilisez le bouton nouveau pour commencer votre collection.</p>
                <a href="{{ route('albums.create') }}" class="btn btn-primary">Créer un album</a>
            </div>
        @endforelse
    </div>

    <div style="margin-top: 40px; display: flex; justify-content: center;">
        @if(method_exists($albums, 'links'))
            {{ $albums->appends(request()->all())->links() }}
        @endif
    </div>

</div>
@endsection