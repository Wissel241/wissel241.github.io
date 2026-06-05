<?php
$title = 'Mes cours';
$user = \App\Core\Auth::user();
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-label">Navigation</div>
      <a href="/student" class="sidebar-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/student/courses" class="sidebar-link active"><i class="fas fa-book"></i> Mes cours</a>
      <a href="/courses" class="sidebar-link"><i class="fas fa-search"></i> Catalogue</a>
      <a href="/student/certificates" class="sidebar-link"><i class="fas fa-certificate"></i> Certificats</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Compte</div>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Mes formations</div>
        <div class="dash-subtitle"><?= count($courses) ?> cours suivi<?= count($courses) > 1 ? 's' : '' ?></div>
      </div>
      <a href="/courses" class="btn btn-primary"><i class="fas fa-plus"></i> Trouver un cours</a>
    </div>

    <?php if (empty($courses)): ?>
      <div class="card"><div class="card-body" style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-graduation-cap" style="font-size:3rem;opacity:.2;margin-bottom:16px;display:block"></i>
        <h3>Aucun cours pour l'instant</h3>
        <p>Inscrivez-vous à une formation pour commencer.</p>
        <a href="/courses" class="btn btn-primary" style="margin-top:16px">Explorer le catalogue</a>
      </div></div>
    <?php else: ?>
      <div class="grid grid-auto">
        <?php foreach ($courses as $c): ?>
        <div class="course-card" style="cursor:default">
          <div class="course-thumb">
            <img src="<?= htmlspecialchars($c['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" alt="">
            <span class="course-level"><?= ucfirst($c['level']) ?></span>
          </div>
          <div class="course-body">
            <div class="course-cat" style="color:<?= htmlspecialchars($c['category_color'] ?? 'var(--primary)') ?>"><?= htmlspecialchars($c['category_name']) ?></div>
            <div class="course-title"><?= htmlspecialchars($c['title']) ?></div>
            <div class="course-teacher">par <?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></div>
            <div style="margin:12px 0">
              <div class="progress"><div class="progress-bar" style="width:<?= $c['progress_percent'] ?>%"></div></div>
              <div style="font-size:.78rem;color:var(--text-muted);margin-top:6px"><?= round($c['progress_percent']) ?>% terminé</div>
            </div>
            <a href="/student/learn/<?= $c['id'] ?>" class="btn btn-primary btn-full btn-sm">
              <?= $c['progress_percent'] > 0 ? 'Continuer' : 'Commencer' ?>
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
