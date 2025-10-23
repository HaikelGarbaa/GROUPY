<?php ?>
<h1>Vendeurs</h1>
<?php if (empty($vendors)): ?>
  <div class="alert alert-info">Aucun vendeur.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Entreprise</th><th>Vendeur</th><th>Statut</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($vendors as $v): ?>
        <tr>
          <td><?= e($v['nom_entreprise']) ?></td>
          <td><?= e($v['prenom'] . ' ' . $v['nom']) ?></td>
          <td><?= $v['est_bloque'] ? 'Bloqué' : 'Actif' ?></td>
          <td>
            <?php if ((int)$v['est_bloque'] === 1): ?>
            <form method="post" action="/groupy/public/index.php?page=manager_vendors" class="d-inline">
              <?php csrf_field(); ?>
              <button class="btn btn-sm btn-success" name="unblock" value="<?= (int)$v['id_user'] ?>">Débloquer</button>
            </form>
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
