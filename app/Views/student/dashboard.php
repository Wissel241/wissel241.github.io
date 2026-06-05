<?php
$title = 'Mon Espace';
$user = \App\Core\Auth::user() ?? [];

// Variables injectées par StudentController@dashboard via extract($data) :
/** @var array{enrolled:int,completed:int,certs:int,quiz_taken:int} $stats */
/** @var array[] $courses */
/** @var array[] $notifications */
?>
<div class="dash-layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div style="padding:0 12px 20px;border-bottom:1px solid var(--border);margin-bottom:20px">
      <div style="display:flex;align-items:center;gap:12px">
        <div class="avatar-initials" style="width:40px;height:40px;font-size:.9rem">
          <?= strtoupper(substr($user['first_name'],0,1).substr($user['last_name'],0,1)) ?>
        </div>
        <div>
          <div style="font-weight:700;font-size:.9rem"><?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?></div>
          <div style="font-size:.75rem;color:var(--text-muted)">Étudiant</div>
        </div>
      </div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Navigation</div>
      <a href="/student" class="sidebar-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/student/courses" class="sidebar-link"><i class="fas fa-book"></i> Mes cours</a>
      <a href="/courses" class="sidebar-link"><i class="fas fa-search"></i> Catalogue</a>
      <a href="/student/certificates" class="sidebar-link"><i class="fas fa-certificate"></i> Certificats</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Compte</div>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <!-- Main -->
  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Bonjour, <?= htmlspecialchars($user['first_name']) ?> 👋</div>
        <div class="dash-subtitle">Continuez votre apprentissage là où vous vous êtes arrêté.</div>
      </div>
      <a href="/courses" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau cours</a>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card stat-card-primary">
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)"><i class="fas fa-book"></i></div>
        <div class="stat-num"><?= $stats['enrolled'] ?></div>
        <div class="stat-lbl">Cours inscrits</div>
      </div>
      <div class="stat-card stat-card-success">
        <div class="stat-icon" style="background:#d1fae5;color:var(--success)"><i class="fas fa-check-circle"></i></div>
        <div class="stat-num"><?= $stats['completed'] ?></div>
        <div class="stat-lbl">Cours terminés</div>
      </div>
      <div class="stat-card stat-card-secondary">
        <div class="stat-icon" style="background:var(--secondary-light);color:var(--secondary)"><i class="fas fa-certificate"></i></div>
        <div class="stat-num"><?= $stats['certs'] ?></div>
        <div class="stat-lbl">Certificats</div>
      </div>
      <div class="stat-card stat-card-warning">
        <div class="stat-icon" style="background:#fef3c7;color:var(--warning)"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-num"><?= $stats['quiz_taken'] ?></div>
        <div class="stat-lbl">Quiz effectués</div>
      </div>
    </div>

    <!-- Courses in progress -->
    <div class="card">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:20px">Mes formations en cours</h3>
        <?php if (empty($courses)): ?>
          <div style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="fas fa-graduation-cap" style="font-size:2.5rem;margin-bottom:12px;display:block;opacity:.3"></i>
            <p>Vous n'êtes inscrit à aucun cours.</p>
            <a href="/courses" class="btn btn-primary" style="margin-top:16px">Explorer le catalogue</a>
          </div>
        <?php else: ?>
          <div style="display:flex;flex-direction:column;gap:16px">
            <?php foreach (array_slice($courses, 0, 5) as $c): ?>
            <a href="/student/learn/<?= $c['id'] ?>" style="display:flex;align-items:center;gap:16px;padding:16px;border:1px solid var(--border);border-radius:var(--radius);transition:box-shadow .2s" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow='none'">
              <img src="<?= htmlspecialchars($c['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" style="width:72px;height:50px;object-fit:cover;border-radius:8px">
              <div style="flex:1;min-width:0">
                <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($c['title']) ?></div>
                <div style="font-size:.8rem;color:var(--text-muted);margin-bottom:8px"><?= htmlspecialchars($c['category_name']) ?></div>
                <div class="progress">
                  <div class="progress-bar" style="width:<?= $c['progress_percent'] ?>%"></div>
                </div>
              </div>
              <div style="text-align:right;flex-shrink:0">
                <div style="font-weight:700;color:var(--primary)"><?= round($c['progress_percent']) ?>%</div>
                <div style="font-size:.75rem;color:var(--text-muted)">terminé</div>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
          <?php if (count($courses) > 5): ?>
          <a href="/student/courses" class="btn btn-outline btn-sm" style="margin-top:16px">Voir tous mes cours</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Notifications -->
    <?php if (!empty($notifications)): ?>
    <div class="card" style="margin-top:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px">Notifications récentes</h3>
        <?php foreach ($notifications as $n): ?>
        <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--border)">
          <div class="badge badge-<?= $n['type'] ?>"><i class="fas fa-bell"></i></div>
          <div>
            <div style="font-weight:600;font-size:.875rem"><?= htmlspecialchars($n['title']) ?></div>
            <div style="font-size:.8rem;color:var(--text-muted)"><?= htmlspecialchars($n['message']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
