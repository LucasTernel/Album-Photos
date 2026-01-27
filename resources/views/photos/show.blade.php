@extends("template")

@section("content")
<div class="main-inner">
    
    {{-- Fil d'ariane --}}
    <div style="margin-bottom: 20px;">
        <a href="{{ route('albums.index') }}" class="link-soft">← Retour à la galerie</a>
        @if($photo->album)
            <span style="color: var(--text-soft); margin: 0 10px;">/</span>
            <a href="{{ route('albums.show', $photo->album->id) }}" class="link-soft">
                📂 {{ $photo->album->titre }}
            </a>
        @endif
    </div>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; align-items: start;">
        
        {{-- COLONNE GAUCHE : L'IMAGE --}}
        <div style="background: rgba(0,0,0,0.3); padding: 20px; border-radius: 12px; border: 1px solid var(--border-color); display: flex; justify-content: center; align-items: center;">
            <img src="{{ asset($photo->url) }}" 
                 alt="{{ $photo->titre }}" 
                 style="max-width: 100%; max-height: 80vh; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        </div>

        {{-- COLONNE DROITE : LES DÉTAILS --}}
        <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 12px; padding: 30px;">
            
            <div class="tag-hero" style="margin-bottom: 15px;">
                <span class="tag-hero-text">Détails de la photo</span>
            </div>

            <h1 style="font-size: 1.8rem; margin: 0 0 10px; line-height: 1.3;">
                {{ $photo->titre }}
            </h1>

            {{-- SECTION NOTES ET ÉTOILES --}}
            <div style="margin-bottom: 30px;">
                @php
                    $moyenne = $photo->moyenne(); 
                    $nbVotes = $photo->notes()->count();
                    $noteArrondie = round($moyenne);
                @endphp

                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="font-size: 1.5rem; color: #fbbf24; letter-spacing: 2px;">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $noteArrondie)
                                ★
                            @else
                                <span style="color: rgba(128,128,128,0.3);">★</span>
                            @endif
                        @endfor
                    </div>
                </div>

                <div style="margin-top: 5px;">
                    <span style="font-size: 1.5rem; font-weight: bold;">
                        {{ number_format($moyenne ?? 0, 2) }}/5
                    </span>
                    <span style="color: var(--text-soft); margin-left: 10px; font-size: 0.9rem;">
                        ({{ $nbVotes }} {{ Str::plural('vote', $nbVotes) }})
                    </span>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                
                {{-- Info Album --}}
                <div>
                    <span style="color: var(--text-soft); font-size: 0.85rem; display: block; margin-bottom: 4px;">ALBUM</span>
                    @if($photo->album)
                        <a href="{{ route('albums.show', $photo->album->id) }}" style="color: var(--accent); text-decoration: none; font-weight: 500;">
                            📂 {{ $photo->album->titre }}
                        </a>
                    @else
                        <span style="color: var(--text-soft);">Aucun album</span>
                    @endif
                </div>

                {{-- Info Date --}}
                <div>
                    <span style="color: var(--text-soft); font-size: 0.85rem; display: block; margin-bottom: 4px;">DATE D'AJOUT</span>
                    <span style="font-weight: 500;">
                        @if(!empty($photo->created_at))
                            {{ \Carbon\Carbon::parse($photo->created_at)->format('d/m/Y') }}
                        @else
                            Date inconnue
                        @endif
                    </span>
                </div>

                {{-- Info Auteur --}}
                <div>
                    <span style="color: var(--text-soft); font-size: 0.85rem; display: block; margin-bottom: 4px;">AJOUTÉ PAR</span>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 24px; height: 24px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: white;">
                            {{ substr($photo->album->user->name ?? '?', 0, 1) }}
                        </div>
                        <span>{{ $photo->album->user->name ?? 'Inconnu' }}</span>
                    </div>
                </div>

            </div>

            {{-- ZONES D'ACTIONS (Suppression OU Notation) --}}
            <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                
                @if(Auth::id() == ($photo->album->user_id ?? 0))
                    
                    {{-- CAS 1 : C'EST MA PHOTO -> JE PEUX SUPPRIMER --}}
                    <form action="{{ route('delete_photo', $photo->id) }}" method="POST" onsubmit="return confirm('Supprimer cette photo ?');">
                        @csrf
                        <button type="submit" class="btn btn-outlined" style="width: 100%; border-color: #ef4444; color: #ef4444;">
                            🗑️ Supprimer la photo
                        </button>
                    </form>

                @else
                    
                    {{-- CAS 2 : CE N'EST PAS MA PHOTO -> JE PEUX NOTER --}}
                    <span style="color: var(--text-soft); font-size: 0.9rem; display: block; margin-bottom: 10px;">
                        Laisser une note :
                    </span>

                    <form action="{{ route('photos.save_note', $photo->id) }}" method="POST" style="display: flex; gap: 10px;">
                        @csrf
                        <select name="note" style="padding: 10px; border-radius: 6px; border: 1px solid var(--border-color); background: var(--card-bg); color: var(--text-main); flex-grow: 1;">
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★ (4)</option>
                            <option value="3">★★★ (3)</option>
                            <option value="2">★★ (2)</option>
                            <option value="1">★ (1)</option>
                        </select>
                        <button type="submit" class="btn btn-primary" style="padding: 0 20px;">
                            OK
                        </button>
                    </form>

                @endif

            </div>

        </div>
    </div>
</div>
@endsection