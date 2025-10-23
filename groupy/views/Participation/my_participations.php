<?php ?>
<h1>Mes participations</h1>

<h4 class="mt-3">Préventes</h4>
<?php if (empty($list)): ?>
  <div class="alert alert-secondary">Aucune participation.</div>
<?php else: ?>
  <ul class="list-group mb-4">
    <?php foreach ($list as $row): ?>
      <li class="list-group-item">
        <strong><?= e($row['nom']) ?></strong>
        — statut: <em><?= e($row['statut']) ?></em>
        — limite: <?= e($row['date_limite']) ?>
        <a class="btn btn-sm btn-outline-primary ms-2" href="/groupy/public/index.php?page=prevente&id=<?= (int)$row['id_prevente'] ?>">voir</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<h4>Mes factures</h4>
<?php if (empty($invoices)): ?>
  <div class="alert alert-secondary">Aucune facture disponible.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Produit</th><th>Montant</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($invoices as $f): ?>
        <tr>
          <td><?= (int)$f['id_facture'] ?></td>
          <td><?= e($f['nom']) ?></td>
          <td><?= number_format((float)$f['montant'],2,',',' ') ?> €</td>
          <td><?= e($f['date_facture']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
