@extends("template")

@section("content")
<main class="main">
    <div class="main-inner">

        {{-- HERO SECTION --}}
        <div class="section-header" style="margin-bottom: 30px; align-items: center;">
            <div class="hero-left">
                <div class="tag-hero">
                    <div class="tag-hero-badge">Pro</div>
                    <span class="tag-hero-text">Compte Membre</span>
                </div>
                <h1 class="hero-title" style="font-size: 2rem; margin-bottom: 5px;">
                    Bonjour, <span>{{ Auth::user()->name }}</span>
                </h1>
                <p class="hero-subtitle" style="margin-bottom: 0;">
                    Gérez vos collections et vos souvenirs.
                </p>
            </div>
            
            <div class="hero-actions">
                <a href="{{ route('albums.create') }}" class="btn btn-primary">
                    <span class="btn-icon">+</span> Nouvel Album
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-outlined" style="border-color: #ef4444; color: #ef4444; margin-left: 10px;">
                        <span class="btn-icon">🚪</span> Déconnexion
                    </button>
                </form>
            </div>
        </div>

        {{-- STATISTIQUES --}}
        <section class="section">
            <div class="features" style="grid-template-columns: repeat(4, 1fr);">
                <div class="feature-item">
                    <div class="feature-icon" style="color: var(--accent);">📁</div>
                    <div class="feature-text">
                        <div class="feature-text-title">{{ $albums_count }}</div>
                        <div class="feature-text-body">Albums</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon" style="color: var(--accent-alt);">📷</div>
                    <div class="feature-text">
                        <div class="feature-text-title">{{ $photos_count }}</div>
                        <div class="feature-text-body">Photos</div>
                    </div>
                </div>
                
            </div>
        </section>

        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.06); margin: 30px 0;">

        <section class="section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Mes Albums Récents</h2>
                </div>
                <a href="{{ route('liste_albums') }}" class="link-soft">Tout voir →</a>
            </div>

            <div class="albums-grid">
                    <a href="{{ route('albums.create') ?? '#' }}" class="card" style="border-style: dashed; border-color: rgba(255,255,255,0.2); align-items: center; justify-content: center; min-height: 220px; background: rgba(255,255,255,0.01);">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--accent-soft); display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 1.5rem; margin-bottom: 10px;">
                        +
                    </div>
                    <span style="font-weight: 500; color: var(--text);">Créer un album</span>
                </a>

                @forelse ($albums as $album)
                <div class="card">
                    <div class="card-thumb">
                        <img src="{{ $album->cover_url }}" alt="Cover">
                        
                        <span class="card-tag">Privé</span>
                        
                        {{-- Lien vers l'édition de l'album --}}
                        <a href="{{ route('edit_album', $album->id) }}" style="position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.6); padding: 4px; border-radius: 6px; cursor: pointer; text-decoration: none;">
                            ✏️
                        </a>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="card-title">{{ $album->titre }}</h3>
                        
                        <div class="card-meta">
                            <span>{{ $album->photos_count }} photos</span>
                            
                            <span style="font-size: 0.75rem; opacity: 0.7;">
                                {{ \Carbon\Carbon::parse($album->creation)->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                    <div style="grid-column: span 2; padding: 20px; color: var(--text-soft);">
                        Vous n'avez pas encore d'album. Cliquez sur "+" pour commencer !
                    </div>
                @endforelse

            </div>
        </section>

        {{-- SECTION PHOTOS RÉCENTES --}}
    <section class="section" style="margin-top: 40px;">
    <div class="section-header">
        <div>
            <h2 class="section-title">Mes Dernières Photos (Albums Perso)</h2>
        </div>
    </div>

    <div class="albums-grid">
        @forelse ($photos as $photo)
        <div class="card">
            <div class="card-thumb">
                {{-- 
                   ATTENTION : Dans votre BDD, certaines URLs contiennent déjà "storage/".
                   Si asset() ajoute aussi le domaine, cela devrait fonctionner si le lien symbolique est fait.
                --}}
                <img src="{{ asset($photo->url) }}" alt="{{ $photo->titre }}" style="object-fit: cover; width: 100%; height: 100%;">
                
                {{-- Bouton suppression --}}
                <form action="{{ route('delete_photo', $photo->id) }}" method="POST" onsubmit="return confirm('Vraiment supprimer cette photo ?')" style="position: absolute; top: 8px; right: 8px;">
                    @csrf
                    <button type="submit" style="background: rgba(0,0,0,0.6); border: none; padding: 4px; border-radius: 6px; cursor: pointer; color: white;">
                        🗑️
                    </button>
                </form>
            </div>
            
            <div class="card-content">
                <h3 class="card-title">{{ $photo->titre }}</h3>
                
                <div class="card-meta">
                    {{-- GESTION DE LA DATE (Sans Timestamps) --}}
                    <span style="font-size: 0.75rem; opacity: 0.7;">
                        @if(!empty($photo->created_at))
                             {{ \Carbon\Carbon::parse($photo->created_at)->format('d/m/Y') }}
                        @else
                             Date inconnue
                        @endif
                    </span>

                    <span style="font-size: 0.75rem; opacity: 0.7; display: flex; align-items: center; gap: 5px;">
                        📁 
                        @if($photo->album)
                            {{ $photo->album->titre }}
                        @else
                            <em style="opacity: 0.5;">Aucun album</em>
                        @endif
                    </span>
                </div>
            </div>
        </div>
        @empty
            <div style="grid-column: span 3; padding: 40px; text-align: center; color: gray;">
                <h3>Aucune photo trouvée</h3>
                <p>Vous n'avez pas encore ajouté de photos dans vos albums.</p>
            </div>
        @endforelse
    </div>
</section>
</section>

    </div>
</main>
@endsection