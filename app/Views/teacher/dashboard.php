<?php $title = 'Espace Formateur'; ?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-label">Formateur</div>
      <a href="/teacher" class="sidebar-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/teacher/course/create" class="sidebar-link"><i class="fas fa-plus-circle"></i> Nouveau cours</a>
    </div>
    <div class="sidebar-section">
      <a href="/" class="sidebar-link"><i class="fas fa-home"></i> Accueil</a>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Espace Formateur</div>
        <div class="dash-subtitle">Gérez vos formations et suivez vos étudiants</div>
      </div>
      <a href="/teacher/course/create" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau cours</a>
    </div>

    <div class="stats-grid">
      <div class="stat-card stat-card-primary">
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)"><i class="fas fa-book"></i></div>
        <div class="stat-num"><?= $stats['courses'] ?></div>
        <div class="stat-lbl">Mes cours</div>
      </div>
      <div class="stat-card stat-card-success">
        <div class="stat-icon" style="background:#d1fae5;color:var(--success)"><i class="fas fa-users"></i></div>
        <div class="stat-num"><?= $stats['students'] ?></div>
        <div class="stat-lbl">Étudiants</div>
      </div>
      <div class="stat-card stat-card-warning">
        <div class="stat-icon" style="background:#fef3c7;color:var(--warning)"><i class="fas fa-euro-sign"></i></div>
        <div class="stat-num"><?= number_format($stats['revenue'], 0, ',', ' ') ?> €</div>
        <div class="stat-lbl">Revenus</div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:20px">Mes formations</h3>
        <?php if (empty($courses)): ?>
        <div style="text-align:center;padding:40px;color:var(--text-muted)">
          <p>Aucun cours créé pour l'instant.</p>
          <a href="/teacher/course/create" class="btn btn-primary" style="margin-top:16px">Créer mon premier cours</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Cours</th><th>Catégorie</th><th>Étudiants</th><th>Statut</th><th>Prix</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($courses as $c): ?>
              <tr>
                <td><span style="font-weight:600"><?= htmlspecialchars($c['title']) ?></span></td>
                <td><?= htmlspecialchars($c['category_name']) ?></td>
                <td><?= $c['student_count'] ?></td>
                <td>
                  <span class="badge badge-<?= $c['status']=='published'?'success':($c['status']=='pending'?'warning':($c['status']=='rejected'?'danger':'gray')) ?>">
                    <?= ucfirst($c['status']) ?>
                  </span>
                </td>
                <td><?= $c['price'] > 0 ? $c['price'].' €' : 'Gratuit' ?></td>
                <td>
                  <a href="/teacher/course/<?= $c['id'] ?>/edit" class="btn btn-outline btn-sm">
                    <i class="fas fa-edit"></i> Éditer
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
