<?php ?>
<h1><?= e($produit['nom'] ?? 'Prévente') ?></h1>
<p class="text-muted"><?= e($produit['categorie'] ?? '') ?></p>
<p><?= nl2br(e($produit['description'] ?? '')) ?></p>

<div class="row g-3">
  <div class="col-md-4">
    <div class="list-group">
      <div class="list-group-item d-flex justify-content-between">
        <span>Prix initial</span><strong><?= number_format((float)$produit['prix'],2,',',' ') ?> €</strong>
      </div>
      <div class="list-group-item d-flex justify-content-between">
        <span>Prix groupé</span><strong><?= number_format((float)$pr['prix_prevente'],2,',',' ') ?> €</strong>
      </div>
      <div class="list-group-item d-flex justify-content-between">
        <span>Seuil minimum</span><strong><?= (int)$pr['nombre_min'] ?></strong>
      </div>
      <div class="list-group-item d-flex justify-content-between">
        <span>Participants</span><strong><?= (int)$participants ?></strong>
      </div>
      <div class="list-group-item d-flex justify-content_between">
        <span>Date limite</span><strong><?= e($pr['date_limite']) ?></strong>
      </div>
      <div class="list-group-item d-flex justify-content-between">
        <span>Statut</span><strong><?= e($pr['statut']) ?></strong>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <?php if ($pr['statut']==='en_attente' && strtotime($pr['date_limite'])>time()): ?>
      <form method="post" action="/groupy/public/index.php?page=participate_post">
        <?php csrf_field(); ?>
        <input type="hidden" name="id_prevente" value="<?= (int)$pr['id_prevente'] ?>">
        <button class="btn btn-success">Participer à la prévente</button>
      </form>
    <?php else: ?>
      <div class="alert alert-secondary">Prévente close.</div>
    <?php endif; ?>

    <?php if ($pr['statut']==='confirmee'): ?>
      <a class="btn btn-outline-danger mt-3" href="/groupy/public/index.php?page=report&id=<?= (int)$pr['id_prevente'] ?>">Signaler le produit</a>
    <?php endif; ?>
  </div>
</div>
