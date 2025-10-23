<?php ?>
<h1>Connexion Admin</h1>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="/groupy/public/index.php?page=admin_login_post" class="col-md-4">
  <?php csrf_field(); ?>
  <div class="mb-3">
    <label class="form-label">Adresse Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Mot de passe</label>
    <input type="password" name="motdepasse" class="form-control" required>
  </div>
  <button class="btn btn-success">Connexion</button>
</form>
