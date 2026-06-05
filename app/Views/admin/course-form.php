<?php $title = 'Créer un cours'; ?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-section">
      <a href="/admin/courses" class="sidebar-link"><i class="fas fa-arrow-left"></i> Retour aux cours</a>
    </div>
  </aside>

  <div class="dash-content">
    <div class="dash-header">
      <div>
        <div class="dash-title">Nouveau cours</div>
        <div class="dash-subtitle">Crée le cours, puis ajoute le contenu et les médias à l'étape suivante</div>
      </div>
    </div>

    <div class="card" style="max-width:780px">
      <div class="card-body">
        <form action="/admin/courses/store" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">

          <div class="form-group">
            <label class="form-label">Titre du cours *</label>
            <input class="form-control" type="text" name="title" required placeholder="Ex: Apprendre PHP 8 de zéro à expert">
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Formateur *</label>
              <select class="form-control" name="teacher_id" required>
                <?php foreach ($teachers as $t): ?>
                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Catégorie *</label>
              <select class="form-control" name="category_id" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label">Niveau</label>
              <select class="form-control" name="level">
                <option value="debutant">Débutant</option>
                <option value="intermediaire">Intermédiaire</option>
                <option value="avance">Avancé</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Statut</label>
              <select class="form-control" name="status">
                <option value="draft">Brouillon</option>
                <option value="published">Publié</option>
                <option value="pending">En attente</option>
                <option value="archived">Archivé</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Description courte</label>
            <textarea class="form-control" name="short_description" rows="2"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Description complète</label>
            <textarea class="form-control" name="description" rows="4"></textarea>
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
            <a href="/admin/courses" class="btn btn-outline">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Créer et continuer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
