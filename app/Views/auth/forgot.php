<?php $title = 'Mot de passe oublié'; ?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="nav-logo" style="justify-content:center">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="logo-text">Edu<strong>Platform</strong></div>
      </div>
    </div>
    <h1 class="auth-title">Mot de passe oublié</h1>
    <p class="auth-subtitle">Entrez votre email pour recevoir un lien de réinitialisation.</p>
    <form action="/auth/forgot" method="POST">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" placeholder="votre@email.com" required autofocus>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-full"><i class="fas fa-paper-plane"></i> Envoyer le lien</button>
    </form>
    <div class="auth-footer"><a href="/auth/login">← Retour à la connexion</a></div>
  </div>
</div>
