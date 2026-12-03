-- À exécuter une seule fois sur une base déjà existante.
-- Le solde Credit existe déjà dans la table users.
INSERT INTO menu (idMenu, nomMenu, Lien, Habilitation)
VALUES (55, 'Acheter des crédits', 'acheterCredits.php', 'C')
ON DUPLICATE KEY UPDATE
  nomMenu = VALUES(nomMenu),
  Lien = VALUES(Lien),
  Habilitation = VALUES(Habilitation);
