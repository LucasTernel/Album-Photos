@extends("template")

@section("content")
<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 600px; width: 100%;">
        
        <div class="auth-header" style="text-align: center; margin-bottom: 30px;">
            <div class="tag-hero" style="justify-content: center; margin-bottom: 10px;">
                <div class="tag-hero-badge">📷</div>
                <span class="tag-hero-text">Upload</span>
            </div>
            <h2 class="auth-title">Ajouter des photos</h2>
            <p class="auth-subtitle">Sélectionnez un album et importez vos souvenirs.</p>
        </div>

        <form action="{{ route('store_photo') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- 1. SÉLECTION DE L'ALBUM --}}
            <div class="form-group">
                <label class="form-label">Choisir l'album de destination</label>
                <div class="select-wrapper" style="position: relative;">
                    <select name="album_id" class="form-input" required style="appearance: none; cursor: pointer;">
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}" {{ (isset($selectedAlbumId) && $selectedAlbumId == $album->id) ? 'selected' : '' }}>
                                📂 {{ $album->titre }}
                            </option>
                        @endforeach
                    </select>
                    {{-- Petite flèche custom --}}
                    <div style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--text-soft);">
                        ▼
                    </div>
                </div>
            </div>

            {{-- 2. ZONE D'UPLOAD (DRAG & DROP) --}}
            <div class="form-group" style="margin-top: 25px;">
                <label class="form-label">Vos images</label>
                
                <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">
                    <div style="font-size: 2rem; margin-bottom: 10px;">☁️</div>
                    <p style="margin: 0; font-weight: 500; color: var(--text);">Cliquez ou déposez vos photos ici</p>
                    <p style="margin: 5px 0 0; font-size: 0.8rem; color: var(--text-soft);">JPG, PNG, WebP (Max 10Mo)</p>
                </div>

                {{-- Input caché --}}
                <input type="file" name="photos[]" id="fileInput" multiple accept="image/*" style="display: none;" onchange="handleFiles(this.files)">
            </div>

            {{-- 3. LISTE DES FICHIERS SÉLECTIONNÉS (Aperçu) --}}
            <div id="fileList" style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px;">
                {{-- Les noms des fichiers apparaîtront ici via JS --}}
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <a href="{{ url()->previous() }}" class="btn btn-outlined" style="flex: 1; text-align: center;">Annuler</a>
                <button type="submit" class="btn btn-primary" style="flex: 2;">
                    <span class="btn-icon">↑</span> Uploader les photos
                </button>
            </div>
        </form>
    </div>
</div>

{{-- CSS SPÉCIFIQUE POUR LA ZONE D'UPLOAD --}}
<style>
    .upload-zone {
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        padding: 40px 20px;
        text-align: center;
        background: rgba(255, 255, 255, 0.02);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .upload-zone:hover, .upload-zone.dragover {
        border-color: var(--accent);
        background: rgba(var(--accent-rgb), 0.05);
        transform: translateY(-2px);
    }

    .file-preview-item {
        background: rgba(255, 255, 255, 0.05);
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>

{{-- SCRIPT JS POUR L'APERÇU --}}
<script>
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');

    // Gestion du Drag & Drop visuel
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        fileInput.files = e.dataTransfer.files;
        handleFiles(e.dataTransfer.files);
    });

    // Affichage des noms de fichiers
    function handleFiles(files) {
        fileList.innerHTML = ''; // Reset la liste
        
        if (files.length > 0) {
            // Change le texte de la zone
            uploadZone.querySelector('p').innerText = files.length + " fichier(s) sélectionné(s)";
            uploadZone.style.borderColor = '#4ade80'; // Vert

            // Liste les fichiers
            Array.from(files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'file-preview-item';
                item.innerHTML = `
                    <span style="color: var(--text-soft);">📄</span>
                    <span style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${file.name}</span>
                    <span style="font-size: 0.75rem; color: var(--text-soft);">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
                `;
                fileList.appendChild(item);
            });
        }
    }
</script>
@endsection