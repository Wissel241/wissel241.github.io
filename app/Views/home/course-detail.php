<?php
$title = $course['title'];
$user = \App\Core\Auth::user();
$lessonCount = 0;
foreach ($chapters as $ch) { $lessonCount += count($ch['lessons']); }
?>
<div style="background:var(--bg-alt);padding:48px 24px">
  <div class="container" style="display:flex;gap:40px;flex-wrap:wrap;align-items:flex-start">
    <div style="flex:1;min-width:300px">
      <div class="course-cat" style="font-weight:700;margin-bottom:8px"><?= htmlspecialchars($course['category_name']) ?></div>
      <h1 style="font-size:2.2rem;font-weight:800;margin-bottom:12px"><?= htmlspecialchars($course['title']) ?></h1>
      <p style="color:var(--text-muted);font-size:1.05rem;margin-bottom:20px"><?= htmlspecialchars($course['short_description'] ?? '') ?></p>
      <div style="display:flex;gap:24px;flex-wrap:wrap;align-items:center;color:var(--text-muted);font-size:.9rem">
        <span><i class="fas fa-star" style="color:var(--warning)"></i> <?= number_format($course['rating_avg'] ?? 0, 1) ?> (<?= (int)($course['rating_count'] ?? 0) ?> avis)</span>
        <span><i class="fas fa-layer-group"></i> <?= count($chapters) ?> chapitres</span>
        <span><i class="fas fa-play-circle"></i> <?= $lessonCount ?> leçons</span>
        <span><i class="fas fa-signal"></i> <?= ucfirst($course['level']) ?></span>
      </div>
      <div style="display:flex;align-items:center;gap:12px;margin-top:20px">
        <div class="avatar-initials" style="width:40px;height:40px;font-size:.9rem">
          <?= strtoupper(substr($course['first_name'],0,1).substr($course['last_name'],0,1)) ?>
        </div>
        <div>
          <div style="font-weight:600">par <?= htmlspecialchars($course['first_name'].' '.$course['last_name']) ?></div>
        </div>
      </div>
    </div>

    <!-- Enroll card -->
    <div class="card" style="width:340px;flex-shrink:0">
      <img src="<?= htmlspecialchars($course['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" style="width:100%;height:190px;object-fit:cover;border-radius:var(--radius) var(--radius) 0 0" alt="">
      <div class="card-body">
        <div style="font-size:1.8rem;font-weight:800;margin-bottom:16px">
          <?= $course['price'] > 0 ? number_format($course['price'], 2).' €' : 'Gratuit' ?>
        </div>
        <?php if ($isEnrolled): ?>
          <a href="/student/learn/<?= $course['id'] ?>" class="btn btn-primary btn-full btn-lg"><i class="fas fa-play"></i> Continuer le cours</a>
        <?php elseif ($user): ?>
          <?php if ($course['price'] > 0): ?>
            <a href="/student/checkout/<?= $course['id'] ?>" class="btn btn-primary btn-full btn-lg"><i class="fas fa-credit-card"></i> Payer <?= number_format($course['price'], 2) ?> €</a>
            <div style="text-align:center;font-size:.75rem;color:var(--text-muted);margin-top:8px"><i class="fab fa-stripe"></i> Paiement sécurisé via Stripe</div>
          <?php else: ?>
            <a href="/student/enroll/<?= $course['id'] ?>" class="btn btn-primary btn-full btn-lg"><i class="fas fa-graduation-cap"></i> S'inscrire gratuitement</a>
          <?php endif; ?>
        <?php else: ?>
          <a href="/auth/login" class="btn btn-primary btn-full btn-lg">Connectez-vous pour vous inscrire</a>
        <?php endif; ?>
        <ul style="list-style:none;margin-top:20px;display:flex;flex-direction:column;gap:10px;font-size:.875rem;color:var(--text-muted)">
          <li><i class="fas fa-check" style="color:var(--success)"></i> Accès à vie</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> Certificat de réussite</li>
          <li><i class="fas fa-check" style="color:var(--success)"></i> <?= $lessonCount ?> leçons</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container" style="max-width:820px">
    <!-- Description -->
    <?php if (!empty($course['description'])): ?>
    <div class="card" style="margin-bottom:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:12px">À propos de ce cours</h3>
        <p style="white-space:pre-line;color:var(--text)"><?= htmlspecialchars($course['description']) ?></p>
      </div>
    </div>
    <?php endif; ?>

    <!-- Objectives -->
    <?php if (!empty($course['objectives'])): ?>
    <div class="card" style="margin-bottom:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:12px">Ce que vous allez apprendre</h3>
        <div style="white-space:pre-line;color:var(--text)"><?= htmlspecialchars($course['objectives']) ?></div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Curriculum -->
    <div class="card" style="margin-bottom:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px">Programme du cours</h3>
        <?php if (empty($chapters)): ?>
          <p style="color:var(--text-muted)">Le programme sera bientôt disponible.</p>
        <?php else: ?>
          <?php foreach ($chapters as $i => $ch): ?>
          <div style="border:1px solid var(--border);border-radius:var(--radius);margin-bottom:12px;overflow:hidden">
            <div style="padding:14px 16px;background:var(--bg-alt);font-weight:600">
              <?= ($i + 1) ?>. <?= htmlspecialchars($ch['title']) ?>
              <span style="float:right;color:var(--text-muted);font-weight:400;font-size:.85rem"><?= count($ch['lessons']) ?> leçons</span>
            </div>
            <?php foreach ($ch['lessons'] as $l): ?>
            <div style="padding:12px 16px;border-top:1px solid var(--border);display:flex;align-items:center;gap:10px;font-size:.9rem">
              <i class="fas fa-<?= $l['type'] === 'video' ? 'play-circle' : ($l['type'] === 'quiz' ? 'clipboard-question' : 'file-alt') ?>" style="color:var(--text-muted)"></i>
              <span style="flex:1"><?= htmlspecialchars($l['title']) ?></span>
              <?php if ($l['is_free']): ?><span class="badge badge-success">Gratuit</span><?php endif; ?>
              <?php if (!empty($l['duration_minutes'])): ?><span style="color:var(--text-muted)"><?= $l['duration_minutes'] ?> min</span><?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Reviews -->
    <div class="card">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px">Avis des étudiants</h3>
        <?php if (empty($ratings)): ?>
          <p style="color:var(--text-muted)">Aucun avis pour le moment.</p>
        <?php else: ?>
          <?php foreach ($ratings as $r): ?>
          <div style="display:flex;gap:12px;padding:14px 0;border-bottom:1px solid var(--border)">
            <div class="avatar-initials" style="width:36px;height:36px;font-size:.75rem;flex-shrink:0">
              <?= strtoupper(substr($r['first_name'],0,1).substr($r['last_name'],0,1)) ?>
            </div>
            <div style="flex:1">
              <div style="display:flex;justify-content:space-between">
                <span style="font-weight:600"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></span>
                <span style="color:var(--warning)">
                  <?php for ($s = 1; $s <= 5; $s++): ?><i class="fa<?= $s <= $r['rating'] ? 's' : 'r' ?> fa-star"></i><?php endfor; ?>
                </span>
              </div>
              <p style="color:var(--text-muted);font-size:.9rem;margin-top:4px"><?= htmlspecialchars($r['review'] ?? '') ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
