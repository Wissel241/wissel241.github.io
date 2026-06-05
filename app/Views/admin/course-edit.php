<?php
$title = 'Éditer : ' . $course['title'];
$csrf = \App\Core\Session::csrfToken();
$statuses = ['draft'=>'Brouillon','pending'=>'En attente','published'=>'Publié','rejected'=>'Refusé','archived'=>'Archivé'];
$levels = ['debutant'=>'Débutant','intermediaire'=>'Intermédiaire','avance'=>'Avancé'];
$lessonTypes = ['text'=>'Texte','video'=>'Vidéo','pdf'=>'PDF/Document','quiz'=>'Quiz'];
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/admin/courses" class="sidebar-link"><i class="fas fa-arrow-left"></i> Retour aux cours</a>
    </div>
    <div class="sidebar-section">
      <a href="/courses/<?= htmlspecialchars($course['slug']) ?>" target="_blank" class="sidebar-link"><i class="fas fa-eye"></i> Voir la page publique</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Éditer le cours</div>
        <div class="dash-subtitle"><?= htmlspecialchars($course['title']) ?></div>
      </div>
      <form action="/admin/courses/<?= $course['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce cours et tout son contenu (chapitres, leçons, médias, inscriptions) ?')">
        <input type="hidden" name="_csrf" value="<?= $csrf ?>">
        <button class="btn btn-danger"><i class="fas fa-trash"></i> Supprimer le cours</button>
      </form>
    </div>

    <!-- ============ INFOS GÉNÉRALES ============ -->
    <div class="card" style="margin-bottom:24px">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px"><i class="fas fa-info-circle"></i> Informations générales</h3>
        <form action="/admin/courses/<?= $course['id'] ?>/update" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">

          <div class="form-group">
            <label class="form-label">Titre *</label>
            <input class="form-control" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Formateur</label>
              <select class="form-control" name="teacher_id">
                <?php foreach ($teachers as $t): ?>
                <option value="<?= $t['id'] ?>" <?= $t['id'] == $course['teacher_id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Catégorie</label>
              <select class="form-control" name="category_id">
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $course['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Niveau</label>
              <select class="form-control" name="level">
                <?php foreach ($levels as $v=>$l): ?><option value="<?= $v ?>" <?= $course['level']===$v?'selected':'' ?>><?= $l ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Statut</label>
              <select class="form-control" name="status">
                <?php foreach ($statuses as $v=>$l): ?><option value="<?= $v ?>" <?= $course['status']===$v?'selected':'' ?>><?= $l ?></option><?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Prix (€)</label>
              <input class="form-control" type="number" name="price" value="<?= htmlspecialchars($course['price']) ?>" min="0" step="0.01">
            </div>
            <div class="form-group">
              <label class="form-label">Durée estimée (heures)</label>
              <input class="form-control" type="number" name="duration_hours" value="<?= (int)$course['duration_hours'] ?>" min="0">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Langue</label>
            <input class="form-control" name="language" value="<?= htmlspecialchars($course['language'] ?? 'Français') ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Description courte</label>
            <textarea class="form-control" name="short_description" rows="2"><?= htmlspecialchars($course['short_description'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Description complète</label>
            <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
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
              <label class="form-label">Image de couverture</label>
              <?php if (!empty($course['thumbnail'])): ?>
              <img src="<?= htmlspecialchars($course['thumbnail']) ?>" style="width:140px;height:90px;object-fit:cover;border-radius:8px;display:block;margin-bottom:8px" alt="">
              <?php endif; ?>
              <input class="form-control" type="file" name="thumbnail" accept="image/*">
              <div class="form-hint">Laisser vide pour conserver l'image actuelle</div>
            </div>
            <div class="form-group">
              <label class="form-label">Vidéo d'aperçu (URL)</label>
              <input class="form-control" name="preview_video" value="<?= htmlspecialchars($course['preview_video'] ?? '') ?>" placeholder="https://youtube.com/...">
            </div>
          </div>

          <label style="display:flex;align-items:center;gap:8px;margin-bottom:16px;cursor:pointer">
            <input type="checkbox" name="is_featured" value="1" <?= $course['is_featured'] ? 'checked' : '' ?>>
            <span>Mettre en avant (cours "featured" sur l'accueil)</span>
          </label>

          <div style="display:flex;justify-content:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les informations</button>
          </div>
        </form>
      </div>
    </div>

    <!-- ============ PROGRAMME : CHAPITRES & LEÇONS ============ -->
    <div class="card">
      <div class="card-body">
        <h3 style="font-weight:700;margin-bottom:16px"><i class="fas fa-list"></i> Programme, vidéos & documents</h3>

        <?php if (empty($chapters)): ?>
          <p style="color:var(--text-muted);margin-bottom:16px">Aucun chapitre. Ajoutez-en un pour commencer.</p>
        <?php endif; ?>

        <?php foreach ($chapters as $ci => $ch): ?>
        <div style="border:1px solid var(--border);border-radius:var(--radius);margin-bottom:16px;overflow:hidden">
          <div style="padding:12px 16px;background:var(--bg-alt);display:flex;justify-content:space-between;align-items:center;gap:12px">
            <strong><?= ($ci+1) ?>. <?= htmlspecialchars($ch['title']) ?></strong>
            <form action="/admin/chapter/<?= $ch['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer ce chapitre et ses leçons ?')">
              <input type="hidden" name="_csrf" value="<?= $csrf ?>">
              <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
              <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>

          <div style="padding:12px 16px">
            <?php if (empty($ch['lessons'])): ?>
              <p style="color:var(--text-muted);font-size:.85rem;margin-bottom:12px">Aucune leçon dans ce chapitre.</p>
            <?php endif; ?>

            <?php foreach ($ch['lessons'] as $l): ?>
            <details style="border:1px solid var(--border);border-radius:8px;margin-bottom:10px">
              <summary style="padding:10px 14px;cursor:pointer;display:flex;align-items:center;gap:10px;font-size:.9rem">
                <i class="fas fa-<?= $l['type']==='video'?'play-circle':($l['type']==='quiz'?'clipboard-question':($l['type']==='pdf'?'file-pdf':'file-alt')) ?>" style="color:var(--text-muted)"></i>
                <span style="flex:1"><?= htmlspecialchars($l['title']) ?></span>
                <span class="badge badge-gray"><?= htmlspecialchars($lessonTypes[$l['type']] ?? $l['type']) ?></span>
                <?php if (!empty($l['video'])): ?><span class="badge badge-primary"><i class="fas fa-video"></i></span><?php endif; ?>
                <?php if (!empty($l['documents'])): ?><span class="badge badge-secondary"><i class="fas fa-paperclip"></i> <?= count($l['documents']) ?></span><?php endif; ?>
              </summary>

              <div style="padding:14px;border-top:1px solid var(--border);background:var(--bg-alt)">
                <!-- Réglages de la leçon -->
                <form action="/admin/lesson/<?= $l['id'] ?>/update" method="POST" style="margin-bottom:18px">
                  <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                  <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                  <div class="grid grid-2">
                    <div class="form-group">
                      <label class="form-label">Titre de la leçon</label>
                      <input class="form-control" name="title" value="<?= htmlspecialchars($l['title']) ?>">
                    </div>
                    <div class="form-group">
                      <label class="form-label">Type</label>
                      <select class="form-control" name="type">
                        <?php foreach ($lessonTypes as $v=>$lbl): ?><option value="<?= $v ?>" <?= $l['type']===$v?'selected':'' ?>><?= $lbl ?></option><?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="form-label">Contenu texte</label>
                    <textarea class="form-control" name="content" rows="3"><?= htmlspecialchars($l['content'] ?? '') ?></textarea>
                  </div>
                  <div class="grid grid-2">
                    <div class="form-group">
                      <label class="form-label">Durée (minutes)</label>
                      <input class="form-control" type="number" name="duration_minutes" value="<?= (int)$l['duration_minutes'] ?>" min="0">
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-top:28px">
                      <input type="checkbox" name="is_free" value="1" <?= $l['is_free'] ? 'checked' : '' ?>>
                      <span>Leçon gratuite (aperçu)</span>
                    </label>
                  </div>
                  <button class="btn btn-outline btn-sm"><i class="fas fa-save"></i> Enregistrer la leçon</button>
                </form>

                <!-- Vidéo -->
                <div style="border-top:1px solid var(--border);padding-top:14px;margin-bottom:18px">
                  <div style="font-weight:600;margin-bottom:8px"><i class="fas fa-video"></i> Vidéo</div>
                  <?php if (!empty($l['video'])): ?>
                    <div style="font-size:.85rem;color:var(--text-muted);margin-bottom:8px">
                      <?php if (!empty($l['video']['url'])): ?>URL : <a href="<?= htmlspecialchars($l['video']['url']) ?>" target="_blank"><?= htmlspecialchars($l['video']['url']) ?></a><br><?php endif; ?>
                      <?php if (!empty($l['video']['file_path'])): ?>Fichier : <?= htmlspecialchars($l['video']['file_path']) ?><?php endif; ?>
                    </div>
                    <form action="/admin/video/<?= $l['video']['id'] ?>/delete" method="POST" style="display:inline-block;margin-bottom:8px" onsubmit="return confirm('Supprimer cette vidéo ?')">
                      <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                      <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                      <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Supprimer la vidéo</button>
                    </form>
                  <?php endif; ?>
                  <form action="/admin/lesson/<?= $l['id'] ?>/video" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                    <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                    <div class="grid grid-2">
                      <div class="form-group">
                        <label class="form-label">Fichier vidéo</label>
                        <input class="form-control" type="file" name="video_file" accept="video/*">
                      </div>
                      <div class="form-group">
                        <label class="form-label">…ou URL (YouTube, Vimeo)</label>
                        <input class="form-control" name="video_url" placeholder="https://...">
                      </div>
                    </div>
                    <button class="btn btn-outline btn-sm"><i class="fas fa-upload"></i> Enregistrer la vidéo</button>
                  </form>
                </div>

                <!-- Documents & images -->
                <div style="border-top:1px solid var(--border);padding-top:14px;margin-bottom:14px">
                  <div style="font-weight:600;margin-bottom:8px"><i class="fas fa-paperclip"></i> Documents & images</div>
                  <?php if (!empty($l['documents'])): ?>
                    <?php foreach ($l['documents'] as $doc): ?>
                    <div style="display:flex;align-items:center;gap:10px;padding:6px 0;font-size:.85rem">
                      <i class="fas fa-file"></i>
                      <a href="<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" style="flex:1"><?= htmlspecialchars($doc['title']) ?></a>
                      <span class="badge badge-gray"><?= htmlspecialchars($doc['file_type']) ?></span>
                      <form action="/admin/document/<?= $doc['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer ce fichier ?')">
                        <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                        <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                        <button class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
                      </form>
                    </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                  <form action="/admin/lesson/<?= $l['id'] ?>/document" method="POST" enctype="multipart/form-data" style="margin-top:8px">
                    <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                    <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                    <div class="grid grid-2">
                      <div class="form-group">
                        <label class="form-label">Fichier (PDF, image, doc...)</label>
                        <input class="form-control" type="file" name="document">
                      </div>
                      <div class="form-group">
                        <label class="form-label">Titre (optionnel)</label>
                        <input class="form-control" name="doc_title" placeholder="Nom affiché">
                      </div>
                    </div>
                    <button class="btn btn-outline btn-sm"><i class="fas fa-upload"></i> Ajouter le fichier</button>
                  </form>
                </div>

                <!-- Supprimer la leçon -->
                <div style="border-top:1px solid var(--border);padding-top:12px;text-align:right">
                  <form action="/admin/lesson/<?= $l['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer cette leçon ?')">
                    <input type="hidden" name="_csrf" value="<?= $csrf ?>">
                    <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Supprimer la leçon</button>
                  </form>
                </div>
              </div>
            </details>
            <?php endforeach; ?>

            <!-- Ajouter une leçon -->
            <form action="/admin/chapter/<?= $ch['id'] ?>/lesson/add" method="POST" style="display:flex;gap:8px;margin-top:10px">
              <input type="hidden" name="_csrf" value="<?= $csrf ?>">
              <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
              <input class="form-control" name="title" placeholder="Titre de la nouvelle leçon" style="flex:1">
              <select class="form-control" name="type" style="width:140px">
                <?php foreach ($lessonTypes as $v=>$lbl): ?><option value="<?= $v ?>"><?= $lbl ?></option><?php endforeach; ?>
              </select>
              <button class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Leçon</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- Ajouter un chapitre -->
        <form action="/admin/courses/<?= $course['id'] ?>/chapter/add" method="POST" style="display:flex;gap:8px;margin-top:8px">
          <input type="hidden" name="_csrf" value="<?= $csrf ?>">
          <input class="form-control" name="title" placeholder="Titre du nouveau chapitre" style="flex:1">
          <button class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un chapitre</button>
        </form>
      </div>
    </div>
  </div>
</div>
