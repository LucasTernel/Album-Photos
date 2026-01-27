@extends("template")

@section("content")
<div class="main-inner">
    
    {{-- En-tête (inchangé) --}}
    <div class="photo-header">
        <div>
            <div class="tag-hero">
                <div class="tag-hero-badge">📷</div>
                <span class="tag-hero-text">Galerie Globale</span>
            </div>
            <h1 class="hero-title">Toutes les <span>Photos</span></h1>
        </div>
        <a href="{{ route('create_album') }}" class="btn btn-primary"><span class="btn-icon">+</span> Ajouter</a>
    </div>

    {{-- GRILLE DES PHOTOS --}}
    <div class="photo-grid">
        @forelse($photos as $photo)
            <div class="photo-card">
                
                {{-- 
                   MODIFICATION ICI : 
                   On ajoute un 5ème argument : la route vers l'album 
                --}}
                <div class="photo-thumb" 
                     onclick="openLightbox(
                        '{{ asset($photo->url) }}', 
                        '{{ addslashes($photo->titre) }}', 
                        '{{ addslashes($photo->album->titre ?? 'Aucun album') }}', 
                        '{{ addslashes($photo->album->user->name ?? 'Anonyme') }}',
                        '{{ $photo->album ? route('albums.show', $photo->album) : '#' }}' 
                     )">
                     
                    <img src="{{ asset($photo->url) }}" alt="{{ $photo->titre }}" class="photo-img" loading="lazy">

                    @if($photo->album)
                        <span class="photo-badge">📂 {{ $photo->album->titre }}</span>
                    @endif
                </div>
                    
                <div class="photo-info">
                    <h3 class="photo-title">{{ $photo->titre }}</h3>
                </div>
            </div>
        @empty
            <div class="photo-empty">
                <p class="photo-empty-title">Aucune photo trouvée.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 40px; display: flex; justify-content: center;">
        @if(method_exists($photos, 'links')) {{ $photos->links() }} @endif
    </div>

</div>

{{-- STRUCTURE DE LA LIGHTBOX --}}
<div id="lightbox" class="lightbox" onclick="if(event.target === this) closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    
    <div class="lightbox-content">
        <img id="lightboxImg" src="" alt="" class="lightbox-img">
        
        <div class="lightbox-details">
            <div id="lightboxTitle" class="lightbox-title"></div>
            
            <div class="lightbox-meta">
                <span id="lightboxUser"></span>
            </div>

            {{-- 
                AJOUT DU BOUTON ICI 
                On lui donne un ID pour pouvoir le modifier en JS
            --}}
            <a id="lightboxLink" href="#" class="lightbox-btn">
                📂 Voir l'album <span id="lightboxAlbumName" style="font-weight: 600;"></span> →
            </a>
        </div>
    </div>
</div>

<script>
    // MODIFICATION DE LA FONCTION JS
    // On ajoute le paramètre 'albumUrl' à la fin
    function openLightbox(url, title, album, user, albumUrl) {
        const lightbox = document.getElementById('lightbox');
        const linkBtn = document.getElementById('lightboxLink');
        
        document.getElementById('lightboxImg').src = url;
        document.getElementById('lightboxTitle').innerText = title;
        document.getElementById('lightboxUser').innerText = 'Posté par ' + user;
        
        // Mise à jour du bouton lien
        document.getElementById('lightboxAlbumName').innerText = album;
        
        // Gestion si pas d'album (lien vide '#')
        if (albumUrl === '#' || albumUrl === '') {
            linkBtn.style.display = 'none'; // On cache le bouton
        } else {
            linkBtn.style.display = 'inline-flex'; // On affiche le bouton
            linkBtn.href = albumUrl; // On met l'URL correcte
        }

        lightbox.style.display = 'flex';
        setTimeout(() => { lightbox.classList.add('active'); }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.remove('active');
        setTimeout(() => {
            lightbox.style.display = 'none';
            document.getElementById('lightboxImg').src = '';
            document.body.style.overflow = 'auto';
        }, 300);
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") closeLightbox();
    });
</script>
@endsection