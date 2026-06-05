<?php $title = 'Catégories'; ?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/admin" class="sidebar-link"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="/admin/users" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a>
      <a href="/admin/courses" class="sidebar-link"><i class="fas fa-book"></i> Formations</a>
      <a href="/admin/categories" class="sidebar-link active"><i class="fas fa-tags"></i> Catégories</a>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Catégories</div>
        <div class="dash-subtitle"><?= count($categories) ?> catégorie<?= count($categories) > 1 ? 's' : '' ?></div>
      </div>
    </div>

    <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">
      <!-- Add form -->
      <div class="card" style="width:320px;flex-shrink:0">
        <div class="card-body">
          <h3 style="font-weight:700;margin-bottom:16px">Nouvelle catégorie</h3>
          <form id="cat-form">
            <div class="form-group">
              <label class="form-label">Nom *</label>
              <input class="form-control" name="name" required>
            </div>
            <div class="form-group">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="2"></textarea>
            </div>
            <div class="grid grid-2">
              <div class="form-group">
                <label class="form-label">Icône</label>
                <input class="form-control" name="icon" value="book" placeholder="book">
                <div class="form-hint">Nom Font Awesome</div>
              </div>
              <div class="form-group">
                <label class="form-label">Couleur</label>
                <input class="form-control" type="color" name="color" value="#2563EB">
              </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-plus"></i> Ajouter</button>
          </form>
        </div>
      </div>

      <!-- List -->
      <div style="flex:1;min-width:300px">
        <div class="grid grid-auto">
          <?php if (empty($categories)): ?>
            <p style="color:var(--text-muted)">Aucune catégorie.</p>
          <?php else: foreach ($categories as $cat): ?>
          <div class="card">
            <div class="card-body" style="display:flex;align-items:center;gap:14px">
              <div style="width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;background:<?= htmlspecialchars($cat['color'] ?: '#2563EB') ?>">
                <i class="fas fa-<?= htmlspecialchars($cat['icon'] ?: 'book') ?>"></i>
              </div>
              <div>
                <div style="font-weight:700"><?= htmlspecialchars($cat['name']) ?></div>
                <div style="font-size:.8rem;color:var(--text-muted)"><?= (int)$cat['course_count'] ?> cours</div>
              </div>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('cat-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = Object.fromEntries(fd.entries());
  payload._csrf = document.querySelector('meta[name=csrf-token]').content;
  const res = await fetch('/admin/categories/store', {
    method: 'POST',
    headers: { 'X-CSRF-Token': payload._csrf, 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await res.json();
  if (data.success) location.reload();
  else alert('Erreur lors de la création');
});
</script>
