<?php $title = 'Modifier : ' . $course['title']; ?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/teacher" class="sidebar-link"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Statut actuel</div>
      <?php
      $map = ['published' => ['success','Publié'], 'pending' => ['warning','En attente de validation'], 'draft' => ['gray','Brouillon'], 'rejected' => ['danger','Refusé']];
      [$cls, $lbl] = $map[$course['status']] ?? ['gray', $course['status']];
      ?>
      <span class="badge badge-<?= $cls ?>" style="margin:8px 12px"><?= $lbl ?></span>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Modifier le cours</div>
        <div class="dash-subtitle"><?= htmlspecialchars($course['title']) ?></div>
      </div>
    </div>

    <!-- Course info -->
    <div class="card" style="max-width:840px;margin-bottom:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px">Informations générales</h3>
        <form action="/teacher/course/<?= $course['id'] ?>/update" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
          <div class="form-group">
            <label class="form-label">Titre *</label>
            <input class="form-control" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
          </div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Catégorie *</label>
              <select class="form-control" name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $course['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Niveau</label>
              <select class="form-control" name="level">
                <?php foreach (['debutant'=>'Débutant','intermediaire'=>'Intermédiaire','avance'=>'Avancé'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= $course['level'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Description courte</label>
            <textarea class="form-control" name="short_description" rows="2"><?= htmlspecialchars($course['short_description'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Description complète</label>
            <textarea class="form-control" name="description" rows="5"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
          </div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Prérequis</label>
              <textarea class="form-control" name="requirements" rows="3"><?= htmlspecialchars($course['requirements'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label">Objectifs</label>
              <textarea class="form-control" name="objectives" rows="3"><?= htmlspecialchars($course['objectives'] ?? '') ?></textarea>
            </div>
          </div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Prix (€)</label>
              <input class="form-control" type="number" name="price" value="<?= htmlspecialchars($course['price']) ?>" min="0" step="0.01">
            </div>
            <div class="form-group">
              <label class="form-label">Image de couverture</label>
              <input class="form-control" type="file" name="thumbnail" accept="image/*">
            </div>
          </div>
          <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px">
            <button type="submit" class="btn btn-outline"><i class="fas fa-save"></i> Enregistrer</button>
            <?php if (in_array($course['status'], ['draft','rejected'])): ?>
            <button type="submit" name="submit_review" value="1" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Soumettre à validation</button>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>

    <!-- Curriculum -->
    <div class="card" style="max-width:840px">
      <div class="card-body">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
          <h3 style="font-weight:700">Programme du cours</h3>
          <button class="btn btn-primary btn-sm" id="add-chapter"><i class="fas fa-plus"></i> Ajouter un chapitre</button>
        </div>
        <div id="chapters-list">
          <?php if (empty($chapters)): ?>
            <p style="color:var(--text-muted)" id="no-chapters">Aucun chapitre. Commencez par en ajouter un.</p>
          <?php endif; ?>
          <?php foreach ($chapters as $i => $ch): ?>
          <div style="border:1px solid var(--border);border-radius:var(--radius);margin-bottom:12px;overflow:hidden" data-chapter="<?= $ch['id'] ?>">
            <div style="padding:12px 16px;background:var(--bg-alt);font-weight:600;display:flex;justify-content:space-between;align-items:center">
              <span><?= ($i+1) ?>. <?= htmlspecialchars($ch['title']) ?></span>
              <button class="btn btn-outline btn-sm add-lesson" data-chapter="<?= $ch['id'] ?>"><i class="fas fa-plus"></i> Leçon</button>
            </div>
            <div class="lessons">
              <?php foreach ($ch['lessons'] as $l): ?>
              <div style="padding:10px 16px;border-top:1px solid var(--border);display:flex;align-items:center;gap:10px;font-size:.9rem">
                <i class="fas fa-<?= $l['type'] === 'video' ? 'play-circle' : ($l['type'] === 'quiz' ? 'clipboard-question' : 'file-alt') ?>" style="color:var(--text-muted)"></i>
                <span><?= htmlspecialchars($l['title']) ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const COURSE_ID = <?= (int)$course['id'] ?>;
const csrf = () => document.querySelector('meta[name=csrf-token]').content;

async function post(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'X-CSRF-Token': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
    body: JSON.stringify({ ...data, _csrf: csrf() })
  });
  return res.json();
}

document.getElementById('add-chapter').addEventListener('click', async () => {
  const title = prompt('Titre du chapitre :');
  if (!title) return;
  const data = await post(`/teacher/chapter/${COURSE_ID}/add`, { title });
  if (data.success) location.reload();
});

document.querySelectorAll('.add-lesson').forEach(btn => {
  btn.addEventListener('click', async () => {
    const title = prompt('Titre de la leçon :');
    if (!title) return;
    const data = await post(`/teacher/lesson/${btn.dataset.chapter}/add`, { title, type: 'video' });
    if (data.success) location.reload();
  });
});
</script>
