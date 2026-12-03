-- À exécuter une seule fois sur une base déjà existante.
-- Les champs propres à un type de compte restent NULL pour les autres comptes.
ALTER TABLE users
  MODIFY Photo varchar(145) DEFAULT NULL COMMENT 'Chemin de la photo de profil du photographe',
  ADD AdresseFacturation varchar(255) DEFAULT NULL AFTER Photo,
  ADD Societe varchar(100) DEFAULT NULL AFTER AdresseFacturation,
  ADD NomPublic varchar(60) DEFAULT NULL AFTER Societe,
  ADD Biographie text DEFAULT NULL AFTER NomPublic,
  ADD SiteWebPhotographe varchar(255) DEFAULT NULL AFTER Biographie;

-- Le sous-menu existant « Modifier le profil » pointe vers la nouvelle page.
UPDATE menu SET Lien = 'profil.php', Habilitation = 'CP' WHERE idMenu = 51;
UPDATE menu SET Habilitation = 'CP' WHERE idMenu = 5;
