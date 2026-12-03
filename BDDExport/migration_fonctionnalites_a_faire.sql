-- À exécuter une seule fois sur une base déjà existante.
-- Les liens ouvrent aFaire.php, qui contrôle aussi les habilitations demandées.
DELETE FROM menu WHERE idMenu IN (21, 52);

UPDATE menu SET nomMenu = 'Catalogue de photos', Lien = 'aFaire.php?f=catalogue', Habilitation = 'ACPV' WHERE idMenu = 11;
UPDATE menu SET nomMenu = 'Acheter des photos', Lien = 'aFaire.php?f=achat-photos', Habilitation = 'C' WHERE idMenu = 12;
UPDATE menu SET nomMenu = 'Ajouter une photo', Lien = 'aFaire.php?f=ajout-photo', Habilitation = 'P' WHERE idMenu = 13;
UPDATE menu SET nomMenu = 'Contact', Lien = NULL, Habilitation = 'ACPV' WHERE idMenu = 3;
UPDATE menu SET nomMenu = 'Nous contacter', Lien = 'aFaire.php?f=contact', Habilitation = 'ACPV' WHERE idMenu = 31;
UPDATE menu SET nomMenu = 'Supprimer mon profil', Lien = 'aFaire.php?f=suppression-compte', Habilitation = 'CP' WHERE idMenu = 54;

INSERT INTO menu (idMenu, nomMenu, Lien, Habilitation) VALUES
  (4, 'Administration', NULL, 'A'),
  (14, 'Rechercher des photos', 'aFaire.php?f=recherche', 'ACPV'),
  (15, 'Promotions', 'aFaire.php?f=promotions', 'ACPV'),
  (16, 'Panier', 'aFaire.php?f=panier', 'C'),
  (17, 'Mes achats', 'aFaire.php?f=mes-achats', 'C'),
  (18, 'Mes photos et ventes', 'aFaire.php?f=mes-photos', 'P'),
  (32, 'Nous trouver', 'aFaire.php?f=emplacement', 'ACPV'),
  (41, 'Gestion des utilisateurs', 'aFaire.php?f=gestion-utilisateurs', 'A'),
  (42, 'Gestion du catalogue', 'aFaire.php?f=gestion-catalogue', 'A'),
  (43, 'Gestion du contenu', 'aFaire.php?f=gestion-contenu', 'A'),
  (44, 'Gestion des commandes', 'aFaire.php?f=gestion-commandes', 'A')
ON DUPLICATE KEY UPDATE
  nomMenu = VALUES(nomMenu),
  Lien = VALUES(Lien),
  Habilitation = VALUES(Habilitation);
