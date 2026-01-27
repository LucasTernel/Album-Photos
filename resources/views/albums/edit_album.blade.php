@extends("template")

@section("content")
<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 900px; width: 100%;">
        
        {{-- ... LE DÉBUT DE TON FICHIER RESTE IDENTIQUE ... --}}
        <div class="auth-header" style="text-align: left; border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 class="auth-title" style="margin-bottom: 5px;">Modifier l'album</h2>
                <p class="auth-subtitle" style="margin: 0;">{{ $album->titre }}</p>
            </div>
            <a href="{{ url('/home') }}" class="btn btn-outlined">Retour</a>
        </div>

        <form action="{{ route('update_album', $album->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- ... TES CHAMPS DE FORMULAIRE IDENTIQUES ... --}}
            
             <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                {{-- Contenu des colonnes (Titre, Cover, Photos) inchangé... --}}
                
                {{-- (Je remets juste le contenu pour que tu te repères) --}}
                <div>
                    {{-- Colonne gauche --}}
                    <h3 style="color: var(--text); font-size: 1.1rem; margin-bottom: 20px;">Informations</h3>
                    <div class="form-group">
                        <label class="form-label">Titre de l'album</label>
                        <input type="text" name="titre" value="{{ $album->titre }}" required class="form-input" />
                    </div>
                    {{-- ... Reste de la colonne gauche ... --}}
                    <div class="form-group" style="margin-top: 20px;">
                        <label class="form-label">Image de couverture</label>
                        <div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px; text-align: center; border: 1px dashed var(--border-color);">
                            <img id="coverPreview" src="{{ $album->cover_url }}" style="height: 160px; max-width: 100%; object-fit: cover; border-radius: 4px; box-shadow: 0 4px 6px rgba(0,0,0,0.3); margin-bottom: 10px;">
                            <p id="previewText" style="font-size: 0.8rem; color: var(--text-soft);">Image actuelle</p>
                        </div>
                        <div style="margin-top: 15px;">
                            <input type="file" name="cover_file" class="form-input" accept="image/*" onchange="previewCover(this)" />
                        </div>
                        <input type="url" name="cover_url" placeholder="https://..." class="form-input" style="margin-top: 10px;" />
                    </div>
                </div>

                <div>
                    {{-- Colonne droite --}}
                    <h3 style="color: var(--text); font-size: 1.1rem; margin-bottom: 20px;">Photos ({{ $album->photos->count() }})</h3>
                    <div class="form-group" style="background: rgba(var(--accent-rgb), 0.1); padding: 15px; border-radius: 8px; border: 1px solid var(--accent-soft);">
                         <label style="color: var(--accent); font-weight: bold;">+ Ajouter des photos</label>
                         <input type="file" name="photos[]" multiple class="form-input" accept="image/*" />
                    </div>
                    {{-- ... Liste des photos existantes inchangée ... --}}
                    @if($album->photos->count() > 0)
                        <div style="margin-top: 10px; max-height: 400px; overflow-y: auto; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                @foreach($album->photos as $photo)
                                    <div class="photo-item" style="position: relative;">
                                        <input type="checkbox" name="delete_photos[]" value="{{ $photo->id }}" id="photo_{{ $photo->id }}" class="delete-checkbox" style="display: none;">
                                        <label for="photo_{{ $photo->id }}" style="display: block; cursor: pointer; position: relative; border-radius: 6px; overflow: hidden; aspect-ratio: 1;">
                                            <img src="{{ asset($photo->url) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            <div class="delete-overlay"><span>🗑️</span></div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 30px 0;">

            <button type="submit" class="btn btn-primary btn-full" style="padding: 15px; font-size: 1.1rem;">
                Enregistrer toutes les modifications
            </button>
        </form>

        {{-- 
           ===========================================
           ZONE DE DANGER MODIFIÉE
           =========================================== 
        --}}
        <div style="margin-top: 50px; border: 1px solid #ef4444; border-radius: 8px; overflow: hidden;">
            <div style="background: rgba(239, 68, 68, 0.1); padding: 15px; border-bottom: 1px solid #ef4444;">
                <h3 style="color: #ef4444; margin: 0; font-size: 1rem;">⚠️ Zone de Danger</h3>
            </div>
            
            <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong style="color: var(--text);">Supprimer cet album</strong>
                    <p style="color: var(--text-soft); font-size: 0.85rem; margin-top: 5px;">
                        Cette action est irréversible. Toutes les photos contenues dans cet album seront aussi supprimées.
                    </p>
                </div>

                {{-- Bouton qui OUVRE la modale (ne soumet pas direct) --}}
                <button type="button" onclick="openDeleteModal()" style="background-color: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.2s;">
                    Supprimer l'album
                </button>
            </div>
        </div>
        
    </div>
</div> 

{{-- 
   ===========================================
   LA MODALE HTML (Cachée par défaut)
   =========================================== 
--}}
<div id="deleteModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-icon-danger">
            !
        </div>
        <h3 class="modal-title">Suppression définitive</h3>
        <p class="modal-text">
            Êtes-vous sûr de vouloir supprimer l'album <strong style="color: white;">{{ $album->titre }}</strong> ?
            <br><br>
            Cette action est <strong>irréversible</strong>. L'album et ses <strong>{{ $album->photos->count() }} photos</strong> seront définitivement effacés de nos serveurs.
        </p>

        <div class="modal-actions">
            {{-- Bouton Annuler --}}
            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">
                Annuler
            </button>

            {{-- Le vrai formulaire de suppression est caché ici --}}
            <form action="{{ route('delete_album', $album->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-danger-confirm">
                    Oui, supprimer
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Script de prévisualisation (inchangé)
    function previewCover(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('coverPreview').src = e.target.result;
                document.getElementById('previewText').innerText = "Nouvelle image sélectionnée (Aperçu)";
                document.getElementById('previewText').style.color = "#4ade80";
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // --- SCRIPT POUR LA MODALE ---
    
    function openDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.style.display = 'flex';
        // Petit délai pour permettre à l'animation CSS (opacity) de se lancer
        setTimeout(() => {
            modal.classList.add('active');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('active');
        // On attend la fin de l'animation (300ms) avant de masquer le div
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    // Fermer si on clique en dehors de la boîte
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    // Fermer avec Echap
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") closeDeleteModal();
    });
</script>
@endsection