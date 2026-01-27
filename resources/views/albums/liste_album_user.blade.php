@extends("template")

@section("content")
<main class="main">
    <div class="main-inner">

        <div class="hero-header">
            <div class="hero-left">
                <div class="tag-hero">
                    <span class="tag-hero-text">Bibliothèque</span>
                </div>
                <h1 class="hero-title">
                    Mes Albums
                </h1>
                <p class="hero-subtitle">
                    Retrouvez l'intégralité de vos {{ $albums->total() }} collections.
                </p>
            </div>
            
            <div class="hero-actions">
                <a href="{{ route('albums.create') ?? '#' }}" class="btn btn-primary">
                    <span class="btn-icon">+</span> Créer un album
                </a>
            </div>
        </div>

        <hr class="divider">

        <div class="albums-grid">

            @forelse ($albums as $album)
            <div class="card">
                <div class="card-thumb">
                <img src="{{$album->cover_image}}" alt="Album Cover">
                   
                    <span class="card-tag">Privé</span>
                    
                    <a href="" class="card-action-btn">
                        ✏️
                    </a>
                </div>
                
                <div class="card-content">
                    <h3 class="card-title">{{ $album->titre }}</h3>
                    <div class="card-meta">
                        <span>{{ $album->photos_count }} photos</span>
                        <span class="opacity-70 text-xs">
                            {{ $album->creation }}
                        </span>
                    </div>
                </div>
            </div>
            @empty
                <div class="text-soft col-span-2 p-5">
                    Aucun album trouvé. C'est le moment d'en créer un !
                </div>
            @endforelse

        </div>

        <div style="margin-top: 40px;">
            {{ $albums->links() }}
        </div>

    </div>
</main>
@endsection