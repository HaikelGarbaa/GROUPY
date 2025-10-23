<?php ?>
<h1>Préventes en cours</h1>
<?php if (empty($list)): ?>
  <div class="alert alert-info">Aucune prévente ouverte.</div>
<?php else: ?>
  <div class="row g-3">
  <?php foreach ($list as $pr): ?>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title"><?= e($pr['nom']) ?></h5>
          <p class="card-subtitle text-muted mb-2"><?= e($pr['categorie']) ?></p>
          <p><?= nl2br(e($pr['description'])) ?></p>
          <p class="mb-1"><strong>Prix groupé:</strong> <?= number_format((float)$pr['prix_prevente'], 2, ',', ' ') ?> €</p>
          <p class="mb-1"><strong>Seuil minimum:</strong> <?= (int)$pr['nombre_min'] ?></p>
          <p class="mb-2"><strong>Date limite:</strong> <?= e($pr['date_limite']) ?></p>
          <a class="btn btn-primary" href="/groupy/public/index.php?page=prevente&id=<?= (int)$pr['id_prevente'] ?>">Voir</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
