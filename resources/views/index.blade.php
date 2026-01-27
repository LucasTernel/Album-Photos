@extends("template")

@section("content")

<div class="main-inner">
    {{-- HERO --}}
    <section class="hero">
        <div class="hero-left">
            <div class="tag-hero">
                <div class="tag-hero-badge">★</div>
                <div class="tag-hero-text">
                    Classez, notez et filtrez vos photos comme jamais.
                </div>
            </div>

            <h1 class="hero-title">
                Donnez vie à vos souvenirs avec <span>Photomania</span>
            </h1>
            <p class="hero-subtitle">
                Un gestionnaire d’album photo élégant pour
                <strong>organiser</strong>, <strong>noter</strong> et
                <strong>redécouvrir</strong> chaque cliché. Filtres par tags, recherche par titre,
                tri par note… tout est pensé pour aller vite.
            </p>

            <div class="hero-actions">
                <a href="{{ route('albums.create') ?? '#' }}" class="btn btn-primary">
                    <span class="btn-icon">📸</span> Créer mon premier album
                </a>
                <a href="{{ route('albums.index') ?? '#' }}" class="btn btn-outlined">
                    Parcourir les albums
                </a>
            </div>

            <p class="hero-note">
                <span>•</span> Photos triées par note, titre, date &nbsp;•&nbsp; Filtre instantané par étiquettes.
            </p>
        </div>
    </section>

    {{-- ALBUMS --}}
    <section class="section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Derniers albums</h2>
                <p class="section-subtitle">
                    Retrouvez rapidement les albums créés récemment.
                </p>
            </div>

            <a href="{{ route('albums.index') }}" class="link-soft">
                Voir tous les albums →
            </a>
        </div>

        <div class="albums-grid">
            @forelse(($albums ?? []) as $album)
                <a href="{{ route('albums.show', $album->id) }}" class="card">
                    <div class="card-thumb">
                        {{-- Utilisation de l'attribut magique cover_url (gère http vs storage) --}}
                        <img src="{{ $album->cover_url }}" alt="Couverture album {{ $album->titre }}">
                        
                        <div class="card-tag">
                            {{ $album->photos_count ?? 0 }} photo(s)
                        </div>
                    </div>

                    <h3 class="card-title">{{ $album->titre }}</h3>
                    <div class="card-meta">
                        <span class="badge-soft">
                            Créé le
                            @if($album->creation)
                                {{ \Carbon\Carbon::parse($album->creation)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </span>
                        
                        <span class="rating">
                            <span class="rating-star">★</span>
                            <span>
                                {{ number_format($album->note ?? 0, 1) }}/5
                            </span>
                        </span>
                    </div>
                </a>
            @empty
                <p class="section-subtitle">Aucun album pour le moment. Commencez en créant votre premier album&nbsp;!</p>
            @endforelse
        </div>
    </section>

    {{-- PHOTOS EN VOGUE --}}
    <section class="section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Photos les mieux notées</h2>
                <p class="section-subtitle">
                    Les clichés qui ressortent le plus dans les différents albums.
                </p>
            </div>

           <a href="{{ url('/photos') }}" class="link-soft">
                Parcourir toutes les photos →
            </a>
        </div>

        <div class="photos-grid">
            @forelse($topPhotos as $photo)
                {{-- Lien vers une éventuelle page détail ou edit --}}
                <a href="#" class="card">
                    <div class="card-thumb">
                        <img src="{{ asset($photo->url) }}" alt="{{ $photo->titre }}">
                        <div class="card-tag">
                            {{-- CORRECTION ICI : Utilisation de l'alias 'moyenne_note' défini dans le contrôleur --}}
                            ★ {{ number_format($photo->moyenne_note, 1) }}/5
                        </div>
                    </div>

                    <h3 class="card-title">{{ $photo->titre }}</h3>
                    <div class="card-meta">
                        <span class="badge-soft">
                            {{ $photo->album->titre ?? 'Album inconnu' }}
                        </span>
                        <span class="rating">
                            <span class="rating-star">★</span>
                            <span>{{ number_format($photo->moyenne_note, 1) }}/5</span>
                        </span>
                    </div>
                </a>
            @empty
                <p class="section-subtitle">Dès que vous aurez noté quelques photos, elles apparaîtront ici.</p>
            @endforelse
        </div>
    </section>

    <section class="features">
        <div class="feature-item">
            <div class="feature-icon">🔎</div>
            <div>
                <div class="feature-text-title">Recherche instantanée</div>
                <div class="feature-text-body">
                    Trouvez une photo en quelques secondes grâce à la recherche par titre,
                    tags et album.
                </div>
            </div>
        </div>

        <div class="feature-item">
            <div class="feature-icon">🏷️</div>
            <div>
                <div class="feature-text-title">Étiquettes illimitées</div>
                <div class="feature-text-body">
                    Classez vos photos par thèmes (voyages, famille, sport, soirées…) et
                    filtrez d’un clic.
                </div>
            </div>
        </div>

        <div class="feature-item">
            <div class="feature-icon">⭐</div>
            <div>
                <div class="feature-text-title">Tri par notes & dates</div>
                <div class="feature-text-body">
                    Mettez en avant vos meilleurs clichés ou vos albums les plus récents
                    pour ne rien oublier.
                </div>
            </div>
        </div>
    </section>
</div>
@endsection