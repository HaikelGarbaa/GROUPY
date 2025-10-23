<?php ?>
<h1>Catégories</h1>

<form method="post" class="row g-3 mb-4">
  <?php csrf_field(); ?>
  <div class="col-md-8">
    <label class="form-label">Libellé</label>
    <input name="lib" class="form-control" required>
  </div>
  <div class="col-md-4 align-self-end">
    <button class="btn btn-primary">Ajouter</button>
  </div>
</form>

<?php if (empty($cats)): ?>
  <div class="alert alert-info">Aucune catégorie.</div>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($cats as $c): ?>
      <li class="list-group-item"><?= e($c['lib']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
