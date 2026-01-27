@extends("template")

@section("content")
<div class="main-inner">
    
    <div style="max-width: 800px; margin: 0 auto; padding: 40px 20px;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <div class="tag-hero" style="justify-content: center; margin-bottom: 10px;">
                <div class="tag-hero-badge">✉️</div>
                <span class="tag-hero-text">Support & Questions</span>
            </div>
            <h1 class="hero-title" style="font-size: 2.5rem;">
                Contactez-<span>Nous</span>
            </h1>
            <p class="hero-subtitle" style="max-width: 500px; margin: 10px auto 0;">
                Une question sur un album ? Un problème technique ? Ou juste envie de dire bonjour ? Remplissez ce formulaire.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start;">
            
            <div>
                <div style="background: var(--card-bg); padding: 30px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <h3 style="margin-top: 0;">Informations</h3>
                    <p style="color: var(--text-soft); font-size: 0.9rem; margin-bottom: 30px;">
                        Vous pouvez aussi nous retrouver sur nos réseaux ou nous envoyer un email direct.
                    </p>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <div style="width: 40px; height: 40px; background: rgba(var(--accent-rgb), 0.1); color: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                @
                            </div>
                            <div>
                                <strong style="display: block; font-size: 0.9rem;">Email</strong>
                                <a href="mailto:contact@lucasternel.com" class="link-soft">contact@lucasternel.com</a>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px; align-items: center;">
                            <div style="width: 40px; height: 40px; background: rgba(var(--accent-rgb), 0.1); color: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                📍
                            </div>
                            <div>
                                <strong style="display: block; font-size: 0.9rem;">Adresse</strong>
                                <span style="color: var(--text-soft); font-size: 0.9rem;">Lens, France</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form action="#" method="POST"> {{-- Pas d'action réelle pour l'instant --}}
                @csrf
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <div class="form-group">
                        <label class="form-label">Votre Nom</label>
                        <input type="text" name="name" class="form-input" placeholder="Jean Dupont" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Votre Email</label>
                        <input type="email" name="email" class="form-input" placeholder="jean@example.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sujet</label>
                        <select name="subject" class="form-input">
                            <option>Question générale</option>
                            <option>Problème technique</option>
                            <option>Signalement</option>
                            <option>Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-input" rows="5" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        Envoyer le message
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection