<?php $title = 'Gestion des utilisateurs'; ?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/admin" class="sidebar-link"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="/admin/users" class="sidebar-link active"><i class="fas fa-users"></i> Utilisateurs</a>
      <a href="/admin/courses" class="sidebar-link"><i class="fas fa-book"></i> Formations</a>
      <a href="/admin/categories" class="sidebar-link"><i class="fas fa-tags"></i> Catégories</a>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Utilisateurs</div>
        <div class="dash-subtitle"><?= $total ?> utilisateurs au total</div>
      </div>
    </div>

    <!-- Search -->
    <div class="card" style="margin-bottom:20px">
      <div class="card-body" style="padding:16px">
        <form method="GET" style="display:flex;gap:12px">
          <input class="form-control" name="search" placeholder="Rechercher par nom ou email..." value="<?= htmlspecialchars($search) ?>" style="max-width:400px">
          <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Rechercher</button>
          <?php if ($search): ?><a href="/admin/users" class="btn btn-outline">Effacer</a><?php endif; ?>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Utilisateur</th>
              <th>Email</th>
              <th>Rôle</th>
              <th>Statut</th>
              <th>Inscrit le</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $u): ?>
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:10px">
                  <div class="avatar-initials" style="width:32px;height:32px;font-size:.7rem">
                    <?= strtoupper(substr($u['first_name'],0,1).substr($u['last_name'],0,1)) ?>
                  </div>
                  <span style="font-weight:600"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <span class="badge badge-<?= $u['role_id'] == 1 ? 'danger' : ($u['role_id'] == 2 ? 'secondary' : 'primary') ?>">
                  <?= htmlspecialchars($u['role_name']) ?>
                </span>
              </td>
              <td>
                <span class="badge badge-<?= $u['is_active'] ? 'success' : 'gray' ?>">
                  <?= $u['is_active'] ? 'Actif' : 'Suspendu' ?>
                </span>
              </td>
              <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
              <td>
                <div style="display:flex;gap:6px">
                  <button class="btn btn-outline btn-sm toggle-user" data-id="<?= $u['id'] ?>" data-active="<?= $u['is_active'] ?>">
                    <?= $u['is_active'] ? 'Suspendre' : 'Activer' ?>
                  </button>
                  <?php if ($u['id'] !== \App\Core\Auth::id()): ?>
                  <button class="btn btn-danger btn-sm delete-user" data-id="<?= $u['id'] ?>" data-confirm="Supprimer cet utilisateur ?">
                    <i class="fas fa-trash"></i>
                  </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="?page=<?= $i ?><?= $search ? '&search='.urlencode($search) : '' ?>" class="page-btn <?= $i == $current_page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
document.querySelectorAll('.toggle-user').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    const res = await fetch(`/admin/users/${id}/toggle`, {
      method: 'POST',
      headers: { 'X-CSRF-Token': document.querySelector('[name=csrf-token]')?.content || '', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
      body: JSON.stringify({ _csrf: document.querySelector('meta[name=csrf-token]').content })
    });
    const data = await res.json();
    if (data.success) location.reload();
  });
});

document.querySelectorAll('.delete-user').forEach(btn => {
  btn.addEventListener('click', async () => {
    if (!confirm('Supprimer cet utilisateur définitivement ?')) return;
    const id = btn.dataset.id;
    const res = await fetch(`/admin/users/${id}/delete`, {
      method: 'POST',
      headers: { 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
      body: JSON.stringify({ _csrf: document.querySelector('meta[name=csrf-token]').content })
    });
    const data = await res.json();
    if (data.success) btn.closest('tr').remove();
  });
});
</script>
