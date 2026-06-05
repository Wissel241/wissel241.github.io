<?php
$title = 'Administration';

// Variables injectées par AdminController@dashboard via extract($data) :
/** @var array{users:int,students:int,teachers:int,courses:int,revenue:float,pending:int} $stats */
/** @var array[] $recentUsers */
/** @var array[] $recentCourses */
/** @var array[] $monthlyStats */
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div style="padding:0 12px 20px;border-bottom:1px solid var(--border);margin-bottom:20px">
      <div style="font-weight:700;font-size:.8rem;color:var(--primary);letter-spacing:.5px">ADMIN PANEL</div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Tableau de bord</div>
      <a href="/admin" class="sidebar-link active"><i class="fas fa-chart-pie"></i> Vue d'ensemble</a>
      <a href="/admin/users" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a>
      <a href="/admin/courses" class="sidebar-link">
        <i class="fas fa-book"></i> Formations
        <?php if ($stats['pending'] > 0): ?>
        <span class="badge badge-warning" style="margin-left:auto"><?= $stats['pending'] ?></span>
        <?php endif; ?>
      </a>
      <a href="/admin/categories" class="sidebar-link"><i class="fas fa-tags"></i> Catégories</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Compte</div>
      <a href="/" class="sidebar-link"><i class="fas fa-home"></i> Accueil</a>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Tableau de bord</div>
        <div class="dash-subtitle">Vue d'ensemble de la plateforme</div>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card stat-card-primary">
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)"><i class="fas fa-users"></i></div>
        <div class="stat-num"><?= number_format($stats['users']) ?></div>
        <div class="stat-lbl">Utilisateurs totaux</div>
      </div>
      <div class="stat-card stat-card-secondary">
        <div class="stat-icon" style="background:var(--secondary-light);color:var(--secondary)"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-num"><?= number_format($stats['students']) ?></div>
        <div class="stat-lbl">Étudiants</div>
      </div>
      <div class="stat-card stat-card-success">
        <div class="stat-icon" style="background:#d1fae5;color:var(--success)"><i class="fas fa-book"></i></div>
        <div class="stat-num"><?= $stats['courses'] ?></div>
        <div class="stat-lbl">Cours totaux</div>
      </div>
      <div class="stat-card stat-card-warning">
        <div class="stat-icon" style="background:#fef3c7;color:var(--warning)"><i class="fas fa-euro-sign"></i></div>
        <div class="stat-num"><?= number_format($stats['revenue'], 0, ',', ' ') ?> €</div>
        <div class="stat-lbl">Revenus totaux</div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
      <!-- Recent users -->
      <div class="card">
        <div class="card-body">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="font-weight:700">Derniers utilisateurs</h3>
            <a href="/admin/users" class="btn btn-outline btn-sm">Voir tout</a>
          </div>
          <?php foreach (array_slice($recentUsers, 0, 5) as $u): ?>
          <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
            <div class="avatar-initials" style="width:34px;height:34px;font-size:.75rem">
              <?= strtoupper(substr($u['first_name'],0,1).substr($u['last_name'],0,1)) ?>
            </div>
            <div style="flex:1">
              <div style="font-weight:600;font-size:.875rem"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></div>
              <div style="font-size:.75rem;color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></div>
            </div>
            <span class="badge badge-<?= $u['role_id'] == 1 ? 'danger' : ($u['role_id'] == 2 ? 'secondary' : 'primary') ?>">
              <?= htmlspecialchars($u['role_name']) ?>
            </span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Recent courses -->
      <div class="card">
        <div class="card-body">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="font-weight:700">Derniers cours</h3>
            <a href="/admin/courses?status=pending" class="btn btn-outline btn-sm">En attente (<?= $stats['pending'] ?>)</a>
          </div>
          <?php foreach (array_slice($recentCourses, 0, 5) as $c): ?>
          <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
            <div style="flex:1">
              <div style="font-weight:600;font-size:.875rem"><?= htmlspecialchars($c['title']) ?></div>
              <div style="font-size:.75rem;color:var(--text-muted)">par <?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></div>
            </div>
            <span class="badge badge-<?= $c['status'] === 'published' ? 'success' : ($c['status'] === 'pending' ? 'warning' : 'gray') ?>">
              <?= ucfirst($c['status']) ?>
            </span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
