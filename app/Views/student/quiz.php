<?php
$title = $quiz['title'];
$attempts = count($previous);
$best = 0;
foreach ($previous as $p) { $best = max($best, (float)$p['score']); }
?>
<meta name="csrf-token" content="<?= \App\Core\Session::csrfToken() ?>">
<div class="section">
  <div class="container" style="max-width:760px">
    <div class="card" style="margin-bottom:20px">
      <div class="card-body">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:6px"><?= htmlspecialchars($quiz['title']) ?></h1>
        <?php if (!empty($quiz['description'])): ?><p style="color:var(--text-muted)"><?= htmlspecialchars($quiz['description']) ?></p><?php endif; ?>
        <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:14px;font-size:.85rem;color:var(--text-muted)">
          <span><i class="fas fa-list-ol"></i> <?= count($quiz['questions']) ?> questions</span>
          <span><i class="fas fa-percentage"></i> Score requis : <?= (int)$quiz['passing_score'] ?>%</span>
          <?php if ($attempts): ?><span><i class="fas fa-history"></i> <?= $attempts ?> tentative<?= $attempts > 1 ? 's' : '' ?> · meilleur : <?= round($best) ?>%</span><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Result placeholder -->
    <div id="quiz-result" style="display:none;margin-bottom:20px"></div>

    <!-- Questions -->
    <form id="quiz-app">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">
      <input type="hidden" name="quiz_id" value="<?= (int)$quiz['id'] ?>">
      <div id="quiz-questions">
        <?php foreach ($quiz['questions'] as $qi => $q):
          $multi = ($q['question_type'] ?? 'single') === 'multiple';
          $inputType = $multi ? 'checkbox' : 'radio';
        ?>
        <div class="card" style="margin-bottom:16px">
          <div class="card-body">
            <div style="font-weight:700;margin-bottom:4px">Question <?= $qi + 1 ?> <span style="font-weight:400;color:var(--text-muted);font-size:.8rem">(<?= (int)$q['points'] ?> pt<?= $q['points'] > 1 ? 's' : '' ?><?= $multi ? ' · plusieurs réponses' : '' ?>)</span></div>
            <p style="margin-bottom:14px"><?= htmlspecialchars($q['question_text']) ?></p>
            <div style="display:flex;flex-direction:column;gap:10px">
              <?php foreach ($q['answers'] as $a): ?>
              <label class="q-opt" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border:1.5px solid var(--border);border-radius:var(--radius);cursor:pointer;transition:border-color .15s,background .15s">
                <input type="<?= $inputType ?>" name="answers[<?= $q['id'] ?>][]" value="<?= $a['id'] ?>" style="accent-color:var(--primary);width:18px;height:18px">
                <span><?= htmlspecialchars($a['answer_text']) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check"></i> Valider mes réponses</button>
      </div>
    </form>
  </div>
</div>

<style>
.q-opt:hover { border-color: var(--primary); }
.q-opt.selected { border-color: var(--primary); background: var(--primary-light); }
.q-opt.correct { border-color: var(--success); background: #d1fae5; }
.q-opt.wrong { border-color: var(--danger); background: #fee2e2; }
</style>

<script>
const form = document.getElementById('quiz-app');

// Visual selection sync
form.querySelectorAll('.q-opt input').forEach(input => {
  input.addEventListener('change', () => {
    if (input.type === 'radio') {
      form.querySelectorAll(`input[name="${input.name}"]`).forEach(o => o.closest('.q-opt').classList.remove('selected'));
    }
    input.closest('.q-opt').classList.toggle('selected', input.checked);
  });
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = form.querySelector('[type=submit]');
  btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Correction...';
  const fd = new FormData(form);
  const res = await fetch('/student/quiz/submit', {
    method: 'POST',
    headers: { 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest' },
    body: fd
  });
  let data;
  try { data = await res.json(); } catch (_) { data = { success: false }; }
  if (!data.success) { alert('Erreur lors de la soumission du quiz.'); btn.disabled = false; btn.innerHTML = 'Valider mes réponses'; return; }

  const r = data.result;
  // Highlight correct / wrong answers
  r.results.forEach(qr => {
    document.querySelectorAll(`input[name="answers[${qr.question_id}][]"]`).forEach(input => {
      const opt = input.closest('.q-opt');
      const id = parseInt(input.value);
      if (qr.correct_answers.includes(id)) opt.classList.add('correct');
      else if (qr.given.map(Number).includes(id)) opt.classList.add('wrong');
      input.disabled = true;
    });
  });

  const box = document.getElementById('quiz-result');
  box.innerHTML = `
    <div class="card"><div class="card-body" style="text-align:center">
      <div style="font-size:3rem;margin-bottom:8px">${r.passed ? '🎉' : '😔'}</div>
      <h2 style="font-size:2rem;font-weight:800">${r.score}%</h2>
      <p style="color:var(--text-muted)">${r.earned}/${r.total} points</p>
      <div class="badge badge-${r.passed ? 'success' : 'danger'}" style="margin:14px auto;font-size:.9rem">${r.passed ? 'Réussi !' : 'Échoué'}</div>
      <div><a href="/student" class="btn btn-outline">Retour au dashboard</a></div>
    </div></div>`;
  box.style.display = 'block';
  btn.style.display = 'none';
  box.scrollIntoView({ behavior: 'smooth' });
});
</script>
