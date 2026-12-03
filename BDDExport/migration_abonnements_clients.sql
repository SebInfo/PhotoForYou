-- À exécuter une seule fois sur une base déjà existante.
ALTER TABLE users
  ADD Abonnement varchar(20) DEFAULT NULL AFTER Credit,
  ADD DateDebutAbonnement date DEFAULT NULL AFTER Abonnement,
  ADD EssaiUtilise tinyint(1) NOT NULL DEFAULT 0 AFTER DateDebutAbonnement;

-- Le menu Tarifs devient la page des abonnements, réservée aux clients.
UPDATE menu SET nomMenu = 'Tarifs', Lien = 'abonnements.php', Habilitation = 'C' WHERE idMenu = 2;
DELETE FROM menu WHERE idMenu = 21;
