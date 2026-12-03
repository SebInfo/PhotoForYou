-- À exécuter une seule fois sur une base déjà existante.
ALTER TABLE users ADD EmailPromo tinyint(1) NOT NULL DEFAULT 0 AFTER Photo;
