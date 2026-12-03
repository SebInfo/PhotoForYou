-- À exécuter une seule fois sur une base existante avant le déploiement.
-- Les anciens mots de passe MD5 ne peuvent pas être transformés en mots de passe modernes :
-- les utilisateurs concernés doivent choisir un nouveau mot de passe.
ALTER TABLE users MODIFY Mdp varchar(255) NOT NULL;
