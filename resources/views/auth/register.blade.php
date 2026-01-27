@extends("template")

@section("content")

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="auth-title">Inscription</h2>
            <p class="auth-subtitle">Rejoignez notre communauté</p>
        </div>

        <form action="{{ route('register') }}" method="post" class="auth-form">
            @csrf

            <div class="form-group">
                <input type="text" name="name" required placeholder="Nom complet" class="form-input" value="{{ old('name') }}" autofocus />
            </div>

            <div class="form-group">
                <input type="email" name="email" required placeholder="Email" class="form-input" value="{{ old('email') }}" />
            </div>

            <div class="form-group">
                <input type="password" name="password" required placeholder="Mot de passe" class="form-input" />
            </div>

            <div class="form-group">
                <input type="password" name="password_confirmation" required placeholder="Confirmer le mot de passe" class="form-input" />
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                S'inscrire
            </button>
        </form>

        <div class="auth-footer">
            Déjà un compte ? 
            <a href="{{ route('login') }}" class="link-accent">Connectez-vous</a>
        </div>
    </div>
</div>

@endsection