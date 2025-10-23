<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function user_find_by_email(string $email): ?array {
    $st = db()->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch();
    return $u ?: null;
}

function user_find_by_id(int $id): ?array {
    $st = db()->prepare("SELECT * FROM utilisateur WHERE id_user = ?");
    $st->execute([$id]);
    $u = $st->fetch();
    return $u ?: null;
}

function user_create(array $data): int {
    $st = db()->prepare("
        INSERT INTO utilisateur (nom, prenom, adresse, phone, email, motdepasse)
        VALUES (?,?,?,?,?,?)
    ");
    $st->execute([
        $data['nom'],
        $data['prenom'],
        $data['adresse'],
        $data['phone'],
        $data['email'],
        password_hash($data['motdepasse'], PASSWORD_BCRYPT),
    ]);
    return (int)db()->lastInsertId();
}

function vendeur_attach(int $idUser, array $v): void {
    $st = db()->prepare("
        INSERT INTO vendeur (id_user, nom_entreprise, siret, adresse_entreprise, email_pro)
        VALUES (?,?,?,?,?)
    ");
    $st->execute([$idUser, $v['nom_entreprise'], $v['siret'], $v['adresse_entreprise'], $v['email_pro']]);
}

function client_attach(int $idUser): void {
    $st = db()->prepare("INSERT INTO client (id_user) VALUES (?)");
    $st->execute([$idUser]);
}

function gestionnaire_list_active_ids(): array {
    $rows = db()->query("SELECT id_user FROM gestionnaire WHERE est_actif=1")->fetchAll(PDO::FETCH_COLUMN);
    return array_map('intval', $rows);
}

function user_update_base(array $data): bool {
    $st = db()->prepare("
        UPDATE utilisateur
        SET nom=?, prenom=?, adresse=?, phone=?, email=?
        WHERE id_user=?
    ");
    return $st->execute([
        $data['nom'], $data['prenom'], $data['adresse'], $data['phone'], $data['email'], $data['id_user']
    ]);
}

function vendeur_update_info(array $data): bool {
    $st = db()->prepare("
        UPDATE vendeur
        SET nom_entreprise=?, siret=?, adresse_entreprise=?, email_pro=?
        WHERE id_user=?
    ");
    return $st->execute([
        $data['nom_entreprise'], $data['siret'], $data['adresse_entreprise'], $data['email_pro'], $data['id_user']
    ]);
}

function detect_role(int $idUser): string {
    $st = db()->prepare("SELECT 1 FROM vendeur WHERE id_user=?");
    $st->execute([$idUser]);
    if ($st->fetch()) return 'vendeur';

    $st = db()->prepare("SELECT 1 FROM client WHERE id_user=?");
    $st->execute([$idUser]);
    if ($st->fetch()) return 'client';

    $st = db()->prepare("SELECT 1 FROM gestionnaire WHERE id_user=?");
    $st->execute([$idUser]);
    if ($st->fetch()) return 'gestionnaire';

    return 'admin';
}
