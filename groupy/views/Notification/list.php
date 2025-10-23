<?php ?>
<h1>Mes notifications</h1>
<?php if (empty($notifs)): ?>
  <div class="alert alert-info">Aucune notification.</div>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($notifs as $n): ?>
      <li class="list-group-item d-flex justify-content-between">
        <div>
          <strong><?= e($n['type']) ?></strong><br>
          <?= nl2br(e($n['message'])) ?>
        </div>
        <span class="text-muted"><?= e($n['created_at']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
