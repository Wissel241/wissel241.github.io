<?php $title = 'Connexion'; ?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="nav-logo" style="justify-content:center">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="logo-text">Edu<strong>Platform</strong></div>
      </div>
    </div>
    <h1 class="auth-title">Bon retour !</h1>
    <p class="auth-subtitle">Connectez-vous pour accéder à vos formations.</p>

    <form action="/auth/login" method="POST">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" placeholder="votre@email.com" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label" for="password">
          Mot de passe
          <a href="/auth/forgot" style="float:right;font-weight:400;color:var(--primary);font-size:.8rem">Oublié ?</a>
        </label>
        <input class="form-control" type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-full">
        <i class="fas fa-sign-in-alt"></i> Se connecter
      </button>
    </form>

    <div class="auth-footer">
      Pas encore de compte ? <a href="/auth/register">S'inscrire gratuitement</a>
    </div>

    <div style="margin-top:24px;padding:16px;background:var(--bg-alt);border-radius:var(--radius-sm);font-size:.8rem">
      <strong>Demo :</strong> admin@elearning.com / password
    </div>
  </div>
</div>
