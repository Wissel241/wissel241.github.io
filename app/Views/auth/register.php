<?php $title = 'Inscription'; ?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="nav-logo" style="justify-content:center">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="logo-text">Edu<strong>Platform</strong></div>
      </div>
    </div>
    <h1 class="auth-title">Créer un compte</h1>
    <p class="auth-subtitle">Rejoignez la communauté EduPlatform.</p>

    <form action="/auth/register" method="POST">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
      <div class="grid grid-2" style="gap:14px">
        <div class="form-group" style="margin:0">
          <label class="form-label">Prénom</label>
          <input class="form-control" type="text" name="first_name" placeholder="Jean" required>
        </div>
        <div class="form-group" style="margin:0">
          <label class="form-label">Nom</label>
          <input class="form-control" type="text" name="last_name" placeholder="Dupont" required>
        </div>
      </div>
      <div class="form-group" style="margin-top:14px">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" placeholder="votre@email.com" required>
      </div>
      <div class="form-group">
        <label class="form-label">Je suis</label>
        <select class="form-control" name="role_id">
          <option value="3">Étudiant</option>
          <option value="2">Formateur</option>
        </select>
        <div class="form-hint">Les comptes formateurs nécessitent une validation par l'admin.</div>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <input class="form-control" type="password" name="password" placeholder="8 caractères minimum" required minlength="8">
      </div>
      <div class="form-group">
        <label class="form-label">Confirmer le mot de passe</label>
        <input class="form-control" type="password" name="password_confirm" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-full">
        <i class="fas fa-user-plus"></i> Créer mon compte
      </button>
    </form>

    <div class="auth-footer">
      Déjà un compte ? <a href="/auth/login">Se connecter</a>
    </div>
  </div>
</div>
