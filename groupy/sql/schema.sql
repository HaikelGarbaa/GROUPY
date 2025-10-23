-- Base de données Groupy (complète)

CREATE TABLE IF NOT EXISTS utilisateur (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  adresse TEXT NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  motdepasse VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vendeur (
  id_user INT PRIMARY KEY,
  nom_entreprise VARCHAR(150) NOT NULL,
  siret VARCHAR(20) NOT NULL,
  adresse_entreprise TEXT NOT NULL,
  email_pro VARCHAR(190) NOT NULL,
  est_bloque TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE IF NOT EXISTS client (
  id_user INT PRIMARY KEY,
  FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE IF NOT EXISTS gestionnaire (
  id_user INT PRIMARY KEY,
  est_actif TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE IF NOT EXISTS categorie (
  id_categorie INT AUTO_INCREMENT PRIMARY KEY,
  id_gestionnaire INT NOT NULL,
  lib VARCHAR(100) NOT NULL,
  FOREIGN KEY (id_gestionnaire) REFERENCES gestionnaire(id_user)
);

CREATE TABLE IF NOT EXISTS produit (
  id_produit INT AUTO_INCREMENT PRIMARY KEY,
  id_vendeur INT NOT NULL,
  id_categorie_ INT NOT NULL,
  nom VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  prix DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (id_vendeur) REFERENCES vendeur(id_user),
  FOREIGN KEY (id_categorie_) REFERENCES categorie(id_categorie)
);

CREATE TABLE IF NOT EXISTS prevente (
  id_prevente INT AUTO_INCREMENT PRIMARY KEY,
  id_produit INT NOT NULL,
  date_limite DATETIME NOT NULL,
  nombre_min INT NOT NULL,
  statut ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
  prix_prevente DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_produit) REFERENCES produit(id_produit),
  INDEX (date_limite), INDEX (statut)
);

CREATE TABLE IF NOT EXISTS prevente_participation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_prevente INT NOT NULL,
  id_client INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_client_prevente (id_prevente, id_client),
  FOREIGN KEY (id_prevente) REFERENCES prevente(id_prevente),
  FOREIGN KEY (id_client) REFERENCES client(id_user)
);

CREATE TABLE IF NOT EXISTS facture (
  id_facture INT AUTO_INCREMENT PRIMARY KEY,
  id_prevente INT NOT NULL,
  id_produit INT NOT NULL,
  id_client INT NOT NULL,
  id_vendeur INT NOT NULL,
  montant DECIMAL(10,2) NOT NULL,
  date_facture DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  pdf_path VARCHAR(255) NULL,
  UNIQUE KEY uniq_facture (id_prevente, id_client),
  FOREIGN KEY (id_prevente) REFERENCES prevente(id_prevente),
  FOREIGN KEY (id_produit) REFERENCES produit(id_produit),
  FOREIGN KEY (id_client) REFERENCES client(id_user),
  FOREIGN KEY (id_vendeur) REFERENCES vendeur(id_user)
);

CREATE TABLE IF NOT EXISTS signalement (
  id_signalement INT AUTO_INCREMENT PRIMARY KEY,
  id_prevente INT NOT NULL,
  id_client INT NOT NULL,
  date_signalement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  motif TEXT NOT NULL,
  UNIQUE KEY uniq_signal_client (id_prevente, id_client),
  FOREIGN KEY (id_prevente) REFERENCES prevente(id_prevente),
  FOREIGN KEY (id_client) REFERENCES client(id_user)
);

CREATE TABLE IF NOT EXISTS notification (
  id_notif INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  type ENUM('vente_confirmee','vente_annulee','vendeur_bloque') NOT NULL,
  message TEXT NOT NULL,
  lu TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE IF NOT EXISTS audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NULL,
  action VARCHAR(100) NOT NULL,
  details JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (id_user, action),
  FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

-- Données de test (hash = test1234)
INSERT INTO utilisateur (nom, prenom, adresse, phone, email, motdepasse) VALUES
('Dupont','Alice','1 rue A, Paris','0600000001','client@test.com', '$2y$10$KQGqf9dG5H6i3lFSGx5U3u7qQX0sE0vZs1t1d7bYF3v8s8GZgW3Q6'),
('Martin','Bob','2 rue B, Lyon','0600000002','vendeur@test.com', '$2y$10$KQGqf9dG5H6i3lFSGx5U3u7qQX0sE0vZs1t1d7bYF3v8s8GZgW3Q6'),
('Admin','Root','3 rue C, Nantes','0600000003','admin@test.com', '$2y$10$KQGqf9dG5H6i3lFSGx5U3u7qQX0sE0vZs1t1d7bYF3v8s8GZgW3Q6');

INSERT INTO client (id_user) VALUES (1);
INSERT INTO vendeur (id_user, nom_entreprise, siret, adresse_entreprise, email_pro, est_bloque)
VALUES (2,'ACME SAS','12345678900011','10 avenue des Tests, Lyon','pro@acme.test',0);

INSERT INTO gestionnaire (id_user, est_actif) VALUES (3,1);

INSERT INTO categorie (id_gestionnaire, lib) VALUES (3,'Informatique'),(3,'Maison'),(3,'Loisirs');

INSERT INTO produit (id_vendeur, id_categorie_, nom, description, prix, image)
VALUES (2,1,'Clavier mécanique','Clavier RGB switchs bleus',79.90,NULL);

INSERT INTO prevente (id_produit, date_limite, nombre_min, statut, prix_prevente)
VALUES (1, DATE_ADD(NOW(), INTERVAL 3 DAY), 3, 'en_attente', 59.90);
