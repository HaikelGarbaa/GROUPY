<?php ?>
<h1>Mes préventes</h1>

<?php if (empty($preventes)): ?>
  <div class="alert alert-info">Aucune prévente.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Produit</th><th>Prix prévente</th><th>Min acheteurs</th><th>Date limite</th><th>Statut</th></tr></thead>
      <tbody>
      <?php foreach ($preventes as $pr): ?>
        <tr>
          <td><?= (int)$pr['id_prevente'] ?></td>
          <td><?= e($pr['nom']) ?></td>
          <td><?= number_format((float)$pr['prix_prevente'], 2, ',', ' ') ?> €</td>
          <td><?= (int)$pr['nombre_min'] ?></td>
          <td><?= e($pr['date_limite']) ?></td>
          <td><?= e($pr['statut']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<hr>
<h2>Publier une prévente</h2>
<form method="post" action="/groupy/public/index.php?page=prevente_create_post" class="row g-3">
  <?php csrf_field(); ?>
  <div class="col-md-3"><label class="form-label">ID Produit</label><input type="number" name="id_produit" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">Prix prévente (€)</label><input type="number" step="0.01" name="prix_prevente" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">Nombre minimum</label><input type="number" name="nombre_minimum" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">Date limite</label><input type="datetime-local" name="date_limite" class="form-control" required></div>
  <div class="col-12"><button class="btn btn-success">Publier</button></div>
</form>
