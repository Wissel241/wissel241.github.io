<?php
$title = 'Mes certificats';
$user = \App\Core\Auth::user();
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-label">Navigation</div>
      <a href="/student" class="sidebar-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/student/courses" class="sidebar-link"><i class="fas fa-book"></i> Mes cours</a>
      <a href="/courses" class="sidebar-link"><i class="fas fa-search"></i> Catalogue</a>
      <a href="/student/certificates" class="sidebar-link active"><i class="fas fa-certificate"></i> Certificats</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Compte</div>
      <a href="/auth/logout" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Mes certificats</div>
        <div class="dash-subtitle"><?= count($certs) ?> certificat<?= count($certs) > 1 ? 's' : '' ?> obtenu<?= count($certs) > 1 ? 's' : '' ?></div>
      </div>
    </div>

    <?php if (empty($certs)): ?>
      <div class="card"><div class="card-body" style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-certificate" style="font-size:3rem;opacity:.2;margin-bottom:16px;display:block"></i>
        <h3>Aucun certificat pour l'instant</h3>
        <p>Terminez un cours à 100% pour obtenir votre certificat.</p>
        <a href="/student/courses" class="btn btn-primary" style="margin-top:16px">Mes cours en cours</a>
      </div></div>
    <?php else: ?>
      <div class="grid grid-auto">
        <?php foreach ($certs as $cert): ?>
        <div class="card">
          <div class="card-body" style="text-align:center">
            <div style="width:64px;height:64px;border-radius:50%;background:var(--secondary-light);color:var(--secondary);display:flex;align-items:center;justify-content:center;font-size:1.6rem;margin:0 auto 16px">
              <i class="fas fa-award"></i>
            </div>
            <h3 style="font-weight:700;font-size:1rem;margin-bottom:8px"><?= htmlspecialchars($cert['title']) ?></h3>
            <div style="font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--text-muted);margin-bottom:6px"><?= htmlspecialchars($cert['certificate_number']) ?></div>
            <div style="font-size:.8rem;color:var(--text-muted)">Obtenu le <?= date('d/m/Y', strtotime($cert['issued_at'])) ?></div>
            <?php if (!empty($cert['file_path'])): ?>
            <a href="<?= htmlspecialchars($cert['file_path']) ?>" class="btn btn-outline btn-sm btn-full" style="margin-top:16px" target="_blank"><i class="fas fa-download"></i> Télécharger</a>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
