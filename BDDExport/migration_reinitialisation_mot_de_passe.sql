-- À exécuter une seule fois sur une base déjà existante.
CREATE TABLE password_reset_tokens (
  id int(11) NOT NULL AUTO_INCREMENT,
  id_user int(11) NOT NULL,
  selector char(16) NOT NULL,
  token_hash char(64) NOT NULL,
  expires_at datetime NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY selector_UNIQUE (selector)
);
