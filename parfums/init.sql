CREATE DATABASE IF NOT EXISTS parfums;
USE parfums;

CREATE TABLE IF NOT EXISTS Produit (
  id_produit INT AUTO_INCREMENT PRIMARY KEY,
  nom_prd VARCHAR(255) NOT NULL,
  prix_actuel VARCHAR(50) NOT NULL,
  ancien_prix VARCHAR(50) DEFAULT NULL,
  img_prd VARCHAR(255) NOT NULL,
  Marque_prd VARCHAR(100) DEFAULT NULL,
  section_prd VARCHAR(100) DEFAULT NULL,
  Dscription_prd TEXT,
  taille_prd VARCHAR(100) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS Panier (
  id_panier INT NOT NULL,
  user_id INT NOT NULL,
  Nom_prd VARCHAR(255) NOT NULL,
  prix_actuel_prd VARCHAR(50) NOT NULL,
  img_prd VARCHAR(255) NOT NULL,
  quantite INT DEFAULT 1,
  PRIMARY KEY (id_panier, user_id)
);

CREATE TABLE IF NOT EXISTS Commande (
  id_commande INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  name VARCHAR(255) NOT NULL,
  img VARCHAR(255) NOT NULL,
  price VARCHAR(50) NOT NULL,
  nom_client VARCHAR(255) NOT NULL,
  email_client VARCHAR(255) NOT NULL,
  n_tele_client VARCHAR(50) NOT NULL,
  adresse_client TEXT NOT NULL,
  payment_method VARCHAR(50) DEFAULT 'COD',
  date_cmd DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS client (
  id_client INT AUTO_INCREMENT PRIMARY KEY,
  nom_client VARCHAR(255) NOT NULL,
  Email_client VARCHAR(255) NOT NULL UNIQUE,
  Mdp_client VARCHAR(255) NOT NULL,
  Date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
  id_ad INT AUTO_INCREMENT PRIMARY KEY,
  email_ad VARCHAR(255) NOT NULL,
  mdp_ad VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS Section (
  id_section INT AUTO_INCREMENT PRIMARY KEY,
  nom_section VARCHAR(255) NOT NULL
);

DROP TABLE IF EXISTS commentaire;
CREATE TABLE Commentaire (
  id_comt INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  contenu_comt TEXT,
  nom_client VARCHAR(255) DEFAULT NULL,
  status ENUM('pending', 'approved') DEFAULT 'pending'
);

-- Seed products
INSERT IGNORE INTO Produit (id_produit, nom_prd, prix_actuel, ancien_prix, img_prd, Marque_prd, section_prd, Dscription_prd, taille_prd) VALUES
(40,'Chanel No. 5','369','868','21008923.jpg','Chanel','Les meilleurs parfums','Le légendaire parfum floral emblématique aux notes d\'aldéhydes et de jasmin.','100ml'),
(41,'Coco Mademoiselle','313',NULL,'4248713.jpg','Chanel','Chanel','Une fragrance fraîche et sensuelle mêlant orange, jasmin et patchouli.','100ml'),
(42,'Bleu de Chanel','1157',NULL,'11122042.jpg','Chanel','Chanel','Un parfum boisé et aromatique intense pour homme au sillage incomparable.','75ml'),
(43,'J\'adore','404',NULL,'11059440.jpg','Dior','Les meilleurs parfums','Un bouquet floral somptueux de ylang-ylang, rose et jasmin.','125ml'),
(44,'Sauvage','1182','1434','37157303.jpg','Dior','Evenement Show','Une composition radicalement fraîche mêlant bergamote et ambre boisée.','50ml'),
(45,'Miss Dior','738','1003','32630385.jpg','Dior','Dior','Un parfum floral ambré aux notes de rose centifolia et de patchouli.','125ml'),
(46,'Acqua di Gio','673','1130','8747010.jpg','Armani','Les pack','Une fragrance marine et fraîche aux notes de bergamote et de cèdre.','100ml'),
(47,'Si','996',NULL,'34690159.jpg','Armani','Armani','Un chypre fruité moderne aux accents de cassis et de vanille.','100ml'),
(48,'Armani Code','801','1066','32630384.jpg','Armani','Les pack','Un parfum oriental boisé aux notes de fève tonka et de tabac.','125ml'),
(49,'Shalimar','941','1412','7703038.jpg','Guerlain','Les meilleurs parfums','Un mythe oriental aux notes de vanille, iris et bergamote.','50ml'),
(50,'La Petite Robe Noire','456','850','16239693.jpg','Guerlain','Guerlain','Une fragrance gourmande et pétillante à la cerise et à l\'amande.','75ml'),
(51,'L\'Instant','308','795','32630378.jpg','Guerlain','Guerlain','Un parfum harmonieux aux notes de magnolia et de miel.','50ml'),
(52,'Black Opium','1184',NULL,'14402561.jpg','Yves Saint Laurent','Evenement Show','Un café-floral intense aux notes de café noir et de vanille.','100ml'),
(53,'Libre','544',NULL,'29899576.jpg','Yves Saint Laurent','Yves Saint Laurent','Une fragrance libre et florale mêlant lavande, fleur d\'oranger et musc.','50ml'),
(54,'La Nuit de L\'Homme','928',NULL,'29611647.jpg','Yves Saint Laurent','Yves Saint Laurent','Un parfum mystérieux aux notes de cardamome, cèdre et lavande.','75ml'),
(55,'Terre d\'Hermes','840','1028','14859274.jpg','Hermes','Evenement Show','Un parfum terreux et élégant aux notes de pamplemousse et de vétiver.','125ml'),
(56,'Twilly','253',NULL,'5812092.jpg','Hermes','Les pack','Une fragrance espiègle et poudrée au gingembre, tubéreuse et santal.','125ml'),
(57,'Eau des Merveilles','996',NULL,'2508558.jpg','Hermes','Hermes','Un sillage enchanteur mêlant notes ambrées et accord de vétiver.','50ml');

-- Seed admin
INSERT IGNORE INTO admin (email_ad, mdp_ad) VALUES ('admin@admin.com', 'admin');

-- Seed sections
INSERT IGNORE INTO Section (nom_section) VALUES
('Chanel'),
('Dior'),
('Armani'),
('Guerlain'),
('Yves Saint Laurent'),
('Hermes'),
('Les meilleurs parfums'),
('Evenement Show'),
('Les pack');
