<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Photomania – Vos albums photo, sublimés</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" />


</head>


<body>
<div class="page">
    {{-- HEADER --}}
    <header class="header">
        <div class="header-inner">
            <a href="{{ route('/')}}" class="brand">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('img/photomania.png') }}" alt="Logo Photomania" class="brand-logo">
                </div>
                <div class="brand-text">
                    <span class="brand-title">Photomania</span>
                    <span class="brand-subtitle">Album photo nouvelle génération</span>
                </div>
            </a>

            <div class="header-nav">
                <nav class="nav-links">
                    <a href="{{ route('/') ?? url('/') }}" class="nav-link nav-link--active">Accueil</a>
                    <a href="{{ route('albums.index') ?? '#' }}" class="nav-link">Albums</a>
                    <a href="{{ route('contact') ?? '#' }}" class="nav-link">Contact</a>
                </nav>
            </div>

            <div class="header-actions">
                @auth
                <a href="{{ route('login') ?? '#' }}" class="btn btn-outlined">
                    <span class="btn-icon">👤</span> Mon Compte
                </a>    
                @endauth

                @guest
                <a href="{{ route('login') ?? '#' }}" class="btn btn-outlined">
                    <span class="btn-icon">👤</span> Connexion
                </a>                
                @endguest
                
                <a href="{{ route('albums.create') }}" class="btn btn-primary">
                    <span class="btn-icon">＋</span> Nouvel album
                </a>
            </div>
        </div>
    </header>


    <main class="main">
        @yield('content')
        @if(session('success'))
            <div id="success-alert" style="
                position: fixed; 
                top: 20px; 
                right: 20px; 
                background: #10b981; /* Vert émeraude */
                color: white; 
                padding: 15px 25px; 
                border-radius: 8px; 
                box-shadow: 0 4px 12px rgba(0,0,0,0.3); 
                z-index: 9999; 
                display: flex; 
                align-items: center; 
                gap: 10px; 
                font-weight: 500;
                backdrop-filter: blur(4px);
                border: 1px solid rgba(255,255,255,0.2);
            ">
                <span style="font-size: 1.2rem;">✅</span>
                {{ session('success') }}
            </div>

            <script>
                setTimeout(function() {
                    var alert = document.getElementById('success-alert');
                    if (alert) {
                        alert.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                        alert.style.opacity = "0";
                        alert.style.transform = "translateY(-20px)";
                        setTimeout(function() { alert.remove(); }, 500);
                    }
                }, 4000);
            </script>
        @endif

    </main>

    <footer class="footer">
        Photomania – Projet d’album photo • Laravel & Eloquent
    </footer>
</div>
</body>
</html>