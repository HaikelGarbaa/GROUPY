<?php ?>
<h1>Nouveau produit</h1>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="/groupy/public/index.php?page=product_create_post" class="col-md-8">
  <?php csrf_field(); ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nom</label>
      <input name="nom" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Catégorie</label>
      <select name="id_categorie" class="form-select" required>
        <option value="">-- Choisir --</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= (int)$c['id_categorie'] ?>"><?= e($c['lib']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">Prix (initial)</label>
      <input type="number" step="0.01" name="prix" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Image (URL temporaire)</label>
      <input name="image" class="form-control" placeholder="/uploads/monimage.jpg">
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Créer</button>
    <a href="/groupy/public/index.php?page=mes_produits" class="btn btn-secondary">Annuler</a>
  </div>
</form>
