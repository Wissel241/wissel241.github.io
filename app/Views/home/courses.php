<?php $title = 'Catalogue des formations'; ?>
<div style="background:var(--bg-alt);padding:40px 24px 20px">
  <div class="container">
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px">Catalogue des formations</h1>
    <p style="color:var(--text-muted)"><?= $total ?> formation<?= $total > 1 ? 's' : '' ?> disponible<?= $total > 1 ? 's' : '' ?></p>
  </div>
</div>

<div class="section" style="padding-top:32px">
  <div class="container" style="display:flex;gap:32px;align-items:flex-start">
    <!-- Filters sidebar -->
    <div style="width:240px;flex-shrink:0">
      <div class="card">
        <div class="card-body">
          <form method="GET" id="filter-form">
            <h4 style="font-weight:700;margin-bottom:16px">Filtres</h4>
            <div class="form-group">
              <label class="form-label">Recherche</label>
              <input class="form-control" name="search" placeholder="Mot-clé..." value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Catégorie</label>
              <select class="form-control" name="category" onchange="this.form.submit()">
                <option value="">Toutes</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $filters['category'] == $cat['slug'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Niveau</label>
              <select class="form-control" name="level" onchange="this.form.submit()">
                <option value="">Tous</option>
                <option value="debutant" <?= $filters['level']=='debutant'?'selected':'' ?>>Débutant</option>
                <option value="intermediaire" <?= $filters['level']=='intermediaire'?'selected':'' ?>>Intermédiaire</option>
                <option value="avance" <?= $filters['level']=='avance'?'selected':'' ?>>Avancé</option>
              </select>
            </div>
            <button class="btn btn-primary btn-full" type="submit"><i class="fas fa-filter"></i> Appliquer</button>
            <?php if (array_filter($filters)): ?>
            <a href="/courses" class="btn btn-outline btn-full" style="margin-top:8px">Réinitialiser</a>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>

    <!-- Courses grid -->
    <div style="flex:1">
      <?php if (empty($items)): ?>
        <div style="text-align:center;padding:80px;color:var(--text-muted)">
          <i class="fas fa-search" style="font-size:3rem;opacity:.2;margin-bottom:16px;display:block"></i>
          <h3>Aucun cours trouvé</h3>
          <p>Essayez de modifier vos critères de recherche.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-auto">
          <?php foreach ($items as $course): ?>
          <a href="/courses/<?= htmlspecialchars($course['slug']) ?>" class="course-card">
            <div class="course-thumb">
              <img src="<?= htmlspecialchars($course['thumbnail'] ?? '/assets/images/default-course.jpg') ?>" alt="">
              <span class="course-level"><?= ucfirst($course['level']) ?></span>
            </div>
            <div class="course-body">
              <div class="course-cat" style="color:<?= htmlspecialchars($course['category_color']) ?>"><?= htmlspecialchars($course['category_name']) ?></div>
              <div class="course-title"><?= htmlspecialchars($course['title']) ?></div>
              <div class="course-teacher">par <?= htmlspecialchars($course['first_name'].' '.$course['last_name']) ?></div>
              <div class="course-meta">
                <span class="course-rating"><i class="fas fa-star"></i> <?= number_format($course['rating_avg'] ?? 0, 1) ?></span>
                <span><i class="fas fa-users"></i> <?= $course['student_count'] ?></span>
                <span class="course-price"><?= $course['price'] > 0 ? number_format($course['price'],2).' €' : 'Gratuit' ?></span>
              </div>
            </div>
          </a>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <div class="pagination">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>" class="page-btn <?= $i == $current_page ? 'active' : '' ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
