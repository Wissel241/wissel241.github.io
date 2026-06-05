<?php $title = 'Créer un cours'; ?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/teacher" class="sidebar-link"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Créer un nouveau cours</div>
        <div class="dash-subtitle">Remplissez les informations de base</div>
      </div>
    </div>

    <div class="card" style="max-width:760px">
      <div class="card-body">
        <form action="/teacher/course/store" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">

          <div class="form-group">
            <label class="form-label">Titre du cours *</label>
            <input class="form-control" type="text" name="title" placeholder="Ex: Apprendre PHP 8 de zéro à expert" required>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Catégorie *</label>
              <select class="form-control" name="category_id" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Niveau *</label>
              <select class="form-control" name="level">
                <option value="debutant">Débutant</option>
                <option value="intermediaire">Intermédiaire</option>
                <option value="avance">Avancé</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Description courte</label>
            <textarea class="form-control" name="short_description" rows="2" placeholder="Résumé en 1-2 phrases..."></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Description complète</label>
            <textarea class="form-control" name="description" rows="5" placeholder="Décrivez le contenu, les objectifs..."></textarea>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Prérequis</label>
              <textarea class="form-control" name="requirements" rows="3" placeholder="Un par ligne..."></textarea>
            </div>
            <div class="form-group">
              <label class="form-label">Objectifs</label>
              <textarea class="form-control" name="objectives" rows="3" placeholder="Un par ligne..."></textarea>
            </div>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Prix (€)</label>
              <input class="form-control" type="number" name="price" value="0" min="0" step="0.01">
              <div class="form-hint">0 = gratuit</div>
            </div>
            <div class="form-group">
              <label class="form-label">Image de couverture</label>
              <input class="form-control" type="file" name="thumbnail" accept="image/*">
            </div>
          </div>

          <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px">
            <a href="/teacher" class="btn btn-outline">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Créer le cours</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
