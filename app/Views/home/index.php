<?php $title = 'Accueil'; ?>
<!-- Hero -->
<section class="hero">
  <div class="container" style="position:relative;z-index:1">
    <div class="hero-badge animate-up"><i class="fas fa-fire"></i> La plateforme N°1 en France</div>
    <h1 class="animate-up delay-1">Apprenez l'informatique avec les <span>meilleurs experts</span></h1>
    <p class="animate-up delay-2">Des formations structurées, des projets concrets et une communauté active pour booster votre carrière.</p>
    <div class="hero-actions animate-up delay-3">
      <a href="/courses" class="btn btn-primary btn-lg"><i class="fas fa-play"></i> Voir les formations</a>
      <a href="/auth/register" class="btn btn-outline btn-lg">S'inscrire gratuitement</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-value"><?= number_format($stats['students']) ?>+</div>
        <div class="stat-label">Étudiants actifs</div>
      </div>
      <div class="stat-item">
        <div class="stat-value"><?= $stats['courses'] ?>+</div>
        <div class="stat-label">Formations</div>
      </div>
      <div class="stat-item">
        <div class="stat-value"><?= $stats['teachers'] ?>+</div>
        <div class="stat-label">Formateurs experts</div>
      </div>
      <div class="stat-item">
        <div class="stat-value">4.8★</div>
        <div class="stat-label">Note moyenne</div>
      </div>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="section" style="background:var(--bg-alt)">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Explorer</span>
      <h2>Toutes les catégories</h2>
      <p>Découvrez nos domaines de formation et trouvez votre prochaine compétence.</p>
    </div>
    <div class="grid grid-4">
      <?php foreach ($categories as $cat): ?>
      <a href="/courses?category=<?= htmlspecialchars($cat['slug']) ?>" class="cat-card">
        <div class="cat-icon" style="background:<?= htmlspecialchars($cat['color'] ?? '#2563EB') ?>22;color:<?= htmlspecialchars($cat['color'] ?? '#2563EB') ?>">
          <i class="fas fa-<?= htmlspecialchars($cat['icon'] ?? 'code') ?>"></i>
        </div>
        <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
        <div class="cat-count"><?= $cat['course_count'] ?> formation<?= $cat['course_count'] > 1 ? 's' : '' ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Courses -->
<?php if (!empty($featured)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Coup de cœur</span>
      <h2>Formations populaires</h2>
      <p>Sélectionnées par nos experts pour leur qualité et leur pertinence.</p>
    </div>
    <div class="grid grid-auto">
      <?php foreach ($featured as $course): ?>
      <a href="/courses/<?= htmlspecialchars($course['slug']) ?>" class="course-card">
        <div class="course-thumb">
          <img src="<?= htmlspecialchars($course['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" alt="<?= htmlspecialchars($course['title']) ?>">
          <span class="course-level"><?= htmlspecialchars(ucfirst($course['level'])) ?></span>
        </div>
        <div class="course-body">
          <div class="course-cat" style="color:<?= htmlspecialchars($course['category_color'] ?? '#2563EB') ?>">
            <?= htmlspecialchars($course['category_name']) ?>
          </div>
          <div class="course-title"><?= htmlspecialchars($course['title']) ?></div>
          <div class="course-teacher">par <?= htmlspecialchars($course['first_name'] . ' ' . $course['last_name']) ?></div>
          <div class="course-meta">
            <span class="course-rating"><i class="fas fa-star"></i> <?= number_format($course['rating_avg'] ?? 0, 1) ?></span>
            <span><i class="fas fa-users"></i> <?= $course['student_count'] ?></span>
            <span class="course-price"><?= $course['price'] > 0 ? number_format($course['price'], 2) . ' €' : 'Gratuit' ?></span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px">
      <a href="/courses" class="btn btn-outline btn-lg">Voir toutes les formations <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section" style="background:linear-gradient(135deg,var(--primary),var(--secondary));text-align:center">
  <div class="container">
    <h2 style="color:white;font-size:2.2rem;font-weight:800;margin-bottom:16px">Prêt à commencer votre apprentissage ?</h2>
    <p style="color:rgba(255,255,255,.8);font-size:1.1rem;margin-bottom:36px">Rejoignez des milliers d'apprenants et transformez votre carrière.</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
      <a href="/auth/register" class="btn btn-lg" style="background:white;color:var(--primary);font-weight:700">
        <i class="fas fa-rocket"></i> Commencer gratuitement
      </a>
      <a href="/courses" class="btn btn-lg btn-outline" style="border-color:rgba(255,255,255,.5);color:white">
        Explorer les cours
      </a>
    </div>
  </div>
</section>
