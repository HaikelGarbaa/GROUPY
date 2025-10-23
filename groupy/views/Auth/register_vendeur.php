<?php ?>
<h1>Inscription vendeur</h1>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="/groupy/public/index.php?page=register_vendeur_post" class="col-md-10">
  <?php csrf_field(); ?>
  <h5>Informations personnelles</h5>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nom</label><input name="nom" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Prénom</label><input name="prenom" class="form-control" required></div>
    <div class="col-12"><label class="form-label">Adresse</label><input name="adresse" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Téléphone</label><input name="phone" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Mot de passe</label><input type="password" name="motdepasse" class="form-control" required></div>
  </div>
  <hr>
  <h5>Informations entreprise</h5>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nom entreprise</label><input name="nom_entreprise" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">SIRET</label><input name="siret" class="form-control" required></div>
    <div class="col-12"><label class="form-label">Adresse entreprise</label><input name="adresse_entreprise" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email pro</label><input type="email" name="email_pro" class="form-control" required></div>
  </div>
  <div class="mt-3">
    <button class="btn btn-success">Créer mon compte vendeur</button>
  </div>
</form>
