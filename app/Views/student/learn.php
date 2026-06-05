<?php
$title = $course['title'];
$isDone = $lesson && in_array($lesson['id'], $completedIds);
?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">

<div class="dash-layout">
  <!-- Curriculum sidebar -->
  <aside class="sidebar">
    <div style="padding:0 12px 16px;border-bottom:1px solid var(--border);margin-bottom:16px">
      <a href="/student/courses" style="font-size:.8rem;color:var(--text-muted)"><i class="fas fa-arrow-left"></i> Mes cours</a>
      <div style="font-weight:700;margin-top:8px"><?= htmlspecialchars($course['title']) ?></div>
      <div class="progress" style="margin-top:10px"><div class="progress-bar" id="progress-bar" style="width:<?= $enrollment['progress_percent'] ?>%"></div></div>
      <div style="font-size:.78rem;color:var(--text-muted);margin-top:6px"><span id="progress-pct"><?= round($enrollment['progress_percent']) ?>%</span> terminé</div>
    </div>
    <?php foreach ($chapters as $i => $ch): ?>
    <div class="sidebar-section">
      <div class="sidebar-label"><?= ($i+1) ?>. <?= htmlspecialchars($ch['title']) ?></div>
      <?php foreach ($ch['lessons'] as $l): ?>
      <?php $done = in_array($l['id'], $completedIds); $active = $lesson && $l['id'] == $lesson['id']; ?>
      <a href="/student/learn/<?= $course['id'] ?>?lesson=<?= $l['id'] ?>" class="sidebar-link <?= $active ? 'active' : '' ?>">
        <i class="fas fa-<?= $done ? 'check-circle' : ($l['type'] === 'video' ? 'play-circle' : 'file-alt') ?>" style="<?= $done ? 'color:var(--success)' : '' ?>"></i>
        <span style="font-size:.85rem"><?= htmlspecialchars($l['title']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </aside>

  <!-- Lesson content -->
  <div class="dash-content">
    <?php if (!$lesson): ?>
      <div class="card"><div class="card-body" style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-book-open" style="font-size:3rem;opacity:.2;margin-bottom:16px;display:block"></i>
        <h3>Ce cours n'a pas encore de contenu</h3>
        <p>Le formateur ajoutera bientôt des leçons.</p>
      </div></div>
    <?php else: ?>
      <div class="dash-header">
        <div>
          <div class="dash-title"><?= htmlspecialchars($lesson['title']) ?></div>
          <?php if (!empty($lesson['duration_minutes'])): ?>
          <div class="dash-subtitle"><i class="fas fa-clock"></i> <?= $lesson['duration_minutes'] ?> minutes</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Video / media -->
      <?php if ($lesson['type'] === 'video' && (!empty($lesson['video_url']) || !empty($lesson['video_path']))): ?>
      <div class="card" style="margin-bottom:24px">
        <?php $src = $lesson['video_url'] ?: $lesson['video_path']; ?>
        <?php if ($lesson['video_url'] && preg_match('~youtube|youtu\.be|vimeo~', $lesson['video_url'])): ?>
          <div style="position:relative;padding-bottom:56.25%;height:0;border-radius:var(--radius) var(--radius) 0 0;overflow:hidden">
            <iframe src="<?= htmlspecialchars($src) ?>" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0" allowfullscreen></iframe>
          </div>
        <?php else: ?>
          <video controls style="width:100%;border-radius:var(--radius) var(--radius) 0 0">
            <source src="<?= htmlspecialchars($src) ?>">
          </video>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Text content -->
      <div class="card" style="margin-bottom:24px">
        <div class="card-body">
          <?php if (!empty($lesson['content'])): ?>
            <div style="white-space:pre-line;line-height:1.7"><?= htmlspecialchars($lesson['content']) ?></div>
          <?php else: ?>
            <p style="color:var(--text-muted)">Aucun contenu textuel pour cette leçon.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Mark complete -->
      <div style="display:flex;justify-content:flex-end">
        <button id="mark-complete" class="btn <?= $isDone ? 'btn-success' : 'btn-primary' ?> btn-lg"
                data-enrollment="<?= $enrollment['id'] ?>" data-lesson="<?= $lesson['id'] ?>" <?= $isDone ? 'disabled' : '' ?>>
          <?= $isDone ? '✓ Terminé' : 'Marquer comme terminé' ?>
        </button>
      </div>
    <?php endif; ?>
  </div>
</div>
