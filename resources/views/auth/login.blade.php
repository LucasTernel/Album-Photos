@extends("template")

@section("content")


<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="auth-title">Connexion</h2>
            <p class="auth-subtitle">Ravis de vous revoir</p>
        </div>

        <form action="{{ route('login') }}" method="post" class="auth-form">
            @csrf
            
            <div class="form-group">
                <input type="email" name="email" required placeholder="Email" class="form-input" />
            </div>

            <div class="form-group">
                <input type="password" name="password" required placeholder="Mot de passe" class="form-input" />
            </div>

            <div class="form-options">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" class="checkbox-input" />
                    <span class="checkbox-text">Se souvenir de moi</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Se connecter
            </button>
        </form>

        <div class="auth-footer">
            Pas encore de compte ? 
            <a href="{{ route('register') }}" class="link-accent">Créez-en un</a>
        </div>
    </div>
</div>
@endsection