<?php ?>
<h1>Mes produits</h1>
<div class="mb-3">
  <a href="/groupy/public/index.php?page=product_create" class="btn btn-primary">Nouveau produit</a>
  <a href="/groupy/public/index.php?page=mes_preventes" class="btn btn-outline-secondary">Mes préventes</a>
</div>

<?php if (!$produits): ?>
  <div class="alert alert-info">Aucun produit pour l’instant.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Créé le</th></tr></thead>
      <tbody>
      <?php foreach ($produits as $p): ?>
        <tr>
          <td><?= (int)$p['id_produit'] ?></td>
          <td><?= e($p['nom']) ?></td>
          <td><?= e($p['categorie']) ?></td>
          <td><?= number_format((float)$p['prix_initial'], 2, ',', ' ') ?> €</td>
          <td><?= e($p['created_at'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
