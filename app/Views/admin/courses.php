<?php $title = 'Gestion des formations'; ?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/admin" class="sidebar-link"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="/admin/users" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a>
      <a href="/admin/courses" class="sidebar-link active"><i class="fas fa-book"></i> Formations</a>
      <a href="/admin/categories" class="sidebar-link"><i class="fas fa-tags"></i> Catégories</a>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Formations</div>
        <div class="dash-subtitle"><?= count($courses) ?> formation<?= count($courses) > 1 ? 's' : '' ?></div>
      </div>
      <a href="/admin/courses/create" class="btn btn-primary"><i class="fas fa-plus"></i> Créer un cours</a>
    </div>

    <!-- Status filter -->
    <div class="card" style="margin-bottom:20px">
      <div class="card-body" style="padding:16px;display:flex;gap:8px;flex-wrap:wrap">
        <?php
        $tabs = ['' => 'Toutes', 'pending' => 'En attente', 'published' => 'Publiées', 'draft' => 'Brouillons', 'rejected' => 'Refusées'];
        foreach ($tabs as $val => $label): ?>
        <a href="/admin/courses<?= $val ? '?status='.$val : '' ?>" class="btn btn-sm <?= $status === $val ? 'btn-primary' : 'btn-outline' ?>"><?= $label ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Cours</th>
              <th>Formateur</th>
              <th>Catégorie</th>
              <th>Étudiants</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($courses)): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Aucune formation dans cette catégorie.</td></tr>
            <?php else: foreach ($courses as $c): ?>
            <tr data-id="<?= $c['id'] ?>">
              <td>
                <div style="display:flex;align-items:center;gap:10px">
                  <img src="<?= htmlspecialchars($c['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" style="width:48px;height:34px;object-fit:cover;border-radius:6px" alt="">
                  <span style="font-weight:600"><?= htmlspecialchars($c['title']) ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
              <td><?= htmlspecialchars($c['category_name']) ?></td>
              <td><?= (int)$c['student_count'] ?></td>
              <td>
                <?php
                $map = ['published' => ['success','Publié'], 'pending' => ['warning','En attente'], 'draft' => ['gray','Brouillon'], 'rejected' => ['danger','Refusé']];
                [$cls, $lbl] = $map[$c['status']] ?? ['gray', $c['status']];
                ?>
                <span class="badge badge-<?= $cls ?>" data-status><?= $lbl ?></span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap">
                  <a href="/courses/<?= htmlspecialchars($c['slug']) ?>" class="btn btn-outline btn-sm" target="_blank" title="Voir"><i class="fas fa-eye"></i></a>
                  <a href="/admin/courses/<?= $c['id'] ?>/edit" class="btn btn-outline btn-sm" title="Éditer"><i class="fas fa-pen"></i></a>
                  <?php if ($c['status'] === 'pending'): ?>
                  <button class="btn btn-primary btn-sm approve-course" data-id="<?= $c['id'] ?>" data-action="publish">Approuver</button>
                  <button class="btn btn-danger btn-sm approve-course" data-id="<?= $c['id'] ?>" data-action="reject">Refuser</button>
                  <?php endif; ?>
                  <form action="/admin/courses/<?= $c['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer définitivement ce cours et tout son contenu ?')">
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
                    <button class="btn btn-danger btn-sm" title="Supprimer"><i class="fas fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.approve-course').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id, action = btn.dataset.action;
    const res = await fetch(`/admin/courses/${id}/approve`, {
      method: 'POST',
      headers: { 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
      body: JSON.stringify({ _csrf: document.querySelector('meta[name=csrf-token]').content, action })
    });
    const data = await res.json();
    if (data.success) location.reload();
  });
});
</script>
