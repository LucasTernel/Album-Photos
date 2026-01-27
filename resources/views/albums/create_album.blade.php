@extends("template")

@section("content")
<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 600px;">
        <div class="auth-header">
            <h2 class="auth-title">Créer un album</h2>
            <p class="auth-subtitle">Donnez un titre et une couverture à votre collection</p>
        </div>

        <form action="{{ route('albums.store') }}" method="POST" class="auth-form" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label style="color: var(--text-soft); font-size: 0.9rem; margin-bottom: 5px; display:block;">Titre de l'album</label>
                <input type="text" name="titre" required placeholder="Ex: Vacances 2024" class="form-input" autofocus />
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 20px 0;">

            <div class="form-group">
                <label style="color: var(--text-soft); font-size: 0.9rem; margin-bottom: 5px; display:block;">
                    Image de couverture (Fichier)
                </label>
                <input type="file" name="cover_file" class="form-input" accept="image/*" />
            </div>

            <div style="text-align: center; color: var(--text-soft); font-size: 0.8rem; margin: 10px 0;">
                — OU —
            </div>

            <div class="form-group">
                <label style="color: var(--text-soft); font-size: 0.9rem; margin-bottom: 5px; display:block;">
                    Image de couverture (Lien URL)
                </label>
                <input type="url" name="cover_url" placeholder="https://exemple.com/image.jpg" class="form-input" />
            </div>

            <div class="form-group">
                <label style="color: var(--text-soft); font-weight: bold; font-size: 0.9rem; margin-bottom: 5px; display:block;">
                    Ajouter les photos de l'album (Sélection multiple)
                </label>
                <p style="font-size: 0.8rem; color: var(--text-soft); margin-bottom: 10px;">
                    Maintenez la touche <strong>Ctrl</strong> (ou Cmd sur Mac) pour sélectionner plusieurs images à la fois.
                </p>
                
                <input type="file" name="photos[]" multiple class="form-input" accept="image/*" />
            </div>
        
            <button type="submit" class="btn btn-primary btn-full">
                Créer l'album
            </button>
            
            <a href="{{ url('/') }}" class="btn btn-outlined btn-full" style="text-align: center; justify-content: center;">
                Annuler
            </a>
        </form>
    </div>
</div>
@endsection