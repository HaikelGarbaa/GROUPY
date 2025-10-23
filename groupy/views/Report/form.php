<?php ?>
<h1>Signaler le produit</h1>
<form method="post" action="/groupy/public/index.php?page=report_post" class="col-md-8">
  <?php csrf_field(); ?>
  <input type="hidden" name="id_prevente" value="<?= (int)$pr['id_prevente'] ?>">
  <div class="mb-3">
    <label class="form-label">Motif</label>
    <textarea name="motif" class="form-control" rows="5" required></textarea>
  </div>
  <button class="btn btn-danger">Envoyer le signalement</button>
  <a class="btn btn-secondary" href="/groupy/public/index.php?page=participations">Annuler</a>
</form>
