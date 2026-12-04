# PhotoForYou : site pour la vente et l'achat de photos d'Artistes

## But et application
Ce site web est réalisé en classe de BTS SIO option SLAM au lycée Paul Sabatier (Carcassonne) lors de PPE.
Il sert de base de travail pour aborder les concepts nécessaires au programme.

---

## Présentation générale

### Interface

L'interface utilise Bootstrap 5.3.9, chargé depuis le CDN officiel. Bootstrap
5 ne dépend plus de jQuery : le fichier `bootstrap.bundle.min.js` fournit aussi
Popper, nécessaire notamment aux menus déroulants.

### Présentation de la société

La société **AtelierLumière** est un laboratoire photographique professionnel situé à Paris (14ème arrondissement) et créé en 2006. Composé d’une équipe de quatre personnes : *Flippo Raverdi* (dirigeant et photographe), *Sophie Pierre* (partie administrative), *Jean-Marc Tomé et Bernard Guillaume* (retouches et tirages). 
**AtelierLumière** est spécialisé dans le tirage photographique et la retouche pour les professionnels. (Tirages lors d’expositions, retouches pour des magazines...)
Ses principales activités sont les suivantes :
* numérisation de tout support 
* développement de fichiers RAW
* la retouche créative
* Le tirage jet d’encre d’exposition et l’épreuvage

La société AtelierLumière véhicule son image autour de l’artisanal. En effet elle s’est fait une solide réputation chez les photographes auteurs comme chez les professionnels de la mode.

### Contexte
Afin de diversifier son activité et faire profiter de son savoir-faire à un plus grand nombre: la société AtelierLumière voudrait proposer la vente en ligne de photographies d’auteur.
La vente en ligne de photographies est déjà assurée par d’autres concurrents comme : [Fotolia] (http://fr.fotolia.com) , [DarqRoom] (http://www.darqroom.com), etc.
Il sera donc important de se démarquer de ces concurrents en se basant sur la notoriété de le société et son expérience mais aussi en axant sur l’aspect photo d’art !

---

## Expression fonctionelle du besoin

### Objectifs
+ Vente et achat de photographies.
+ Attirer de nouveaux clients. Augmenter le CA et les bénéfices. 

### Cibles et caractéristiques
+ Vendeurs : photographes d’auteur (travaillant avec la société ou pas).
+ Acheteur : magasine, journaux, industriels, particuliers, ...

### Description du contenu

- enregistrement sur le site en tant que photographe ou client.
- la désinscription (cela entraine la perte des crédits et pour un photographe.
- le retrait de toutes ses photos du catalogue)
- catalogue des photos à vendre classer par catégorie.
- photos en promotion ou photos vedettes (les plus regardés ou qui correspondent au contexte) en première page.
- moteur de recherche rapide, avancé/multicritères
- gestion du caddie
- les photos achetées sont archivées chez le client et téléchargeables à tous moments
- Mise en place automatique d’un filigrane lors de la mise en ligne de photo.
Le photographe fixe le prix de vente en nombre de crédit. (minimum 2 crédits-maximum 100 crédits)
- Les photos sont en vente de manière exclusive (un seul achat après retrait du catalogue)
- L’achat se fait à partir de crédits que l’on doit acheter. (1 crédit = 5 euros)

### Planning & coût

## Exigences fonctionnelles

1. Pricipales composantes
- Gestion des utilisateurs
- Identification des utilisateurs
- Gestion de l'espace client/photographe
- Gestion des commandes
- Gestion de paiements
- Gestion du catalogue
- Moteur de recherche

2. Fonctionnalités en "front office"
- Identification
- Catalogue des photos
- Gestion de l'espace photographe
- Gestion de l'esapce clien
- Gestion des commandes
- Catalogue des photos

3. Fonctionnalités en "back-office"
- Gestion des utilisateurs
- Gestion du contenu informationnel
- Gestion du catalogue

## Mise à jour de sécurité des mots de passe

Les nouveaux comptes utilisent maintenant les fonctions PHP `password_hash()` et
`password_verify()` à la place de MD5.

Pour une base de données déjà installée, exécuter une fois le fichier
`BDDExport/migration_mot_de_passe_moderne.sql` afin d'agrandir la colonne
`Mdp`.

Les anciens mots de passe MD5 ne peuvent pas être convertis en mots de passe
modernes. Les comptes existants doivent donc être recréés ou leurs mots de
passe réinitialisés.

## Configuration locale

Les paramètres de connexion à MySQL et l'URL de base du site ne sont pas
versionnés. Copier `config/local.example.php` vers `config/local.php`, puis
renseigner les identifiants MySQL et l'URL de base utilisée par MAMP. Le fichier
`config/local.php` est ignoré par Git, et le dossier `config` est interdit
d'accès direct par Apache.

## Menus et habilitations

Le menu affiché est lu dans la table `menu`. Chaque ligne possède une colonne
`Habilitation` qui contient les codes autorisés :

- `A` : administrateur ;
- `C` : client ;
- `P` : photographe ;
- `V` : visiteur non connecté.

Après une connexion, le type de l'utilisateur est converti en code puis
enregistré dans `$_SESSION['habilitation']`. Un visiteur reçoit le code `V`.
Un menu est affiché lorsque son code est présent dans la colonne
`Habilitation`. Par exemple, `ACPV` est visible pour tous les profils, alors
que `AP` est réservé aux administrateurs et photographes.

L'identifiant `idMenu` définit aussi l'arborescence :

- `1` est un menu principal ;
- `12` est un sous-menu de `1` ;
- `123` est un sous-menu de `12`, donc indirectement de `1`.

Cette logique fonctionne pour autant de niveaux que nécessaire. La colonne
`Lien` fournit l'adresse du menu. Si elle est vide, le libellé est affiché
mais désactivé jusqu'à la création de la page correspondante.

## Inscription des utilisateurs

Le formulaire d'inscription est contrôlé dans le navigateur pour guider
l'utilisateur, mais aussi dans PHP avant toute écriture dans la base de
données. Les contrôles serveur vérifient :

- le nom et le prénom : de 1 à 30 caractères, avec des lettres, espaces,
  apostrophes ou tirets ;
- une adresse e-mail valide, non déjà utilisée et limitée à 50 caractères ;
- un mot de passe d'au moins 8 caractères avec une majuscule, une minuscule
  et un chiffre ;
- la confirmation du mot de passe ;
- le type de compte, obligatoirement `client` ou `photographe`.

Un administrateur ne peut donc pas être créé depuis le formulaire public.
Après une inscription réussie, l'utilisateur est redirigé vers la page de
connexion. Un message temporaire confirme la création du compte et l'adresse
e-mail est préremplie. Ce message n'est affiché qu'une seule fois. En cas
d'erreur, le formulaire conserve le nom, le prénom, l'adresse e-mail et le
type de compte choisis.

La case d'inscription aux e-mails promotionnels est enregistrée dans la colonne
`EmailPromo` de la table `users`.

Le formulaire protège aussi sa requête POST avec un jeton CSRF associé à la
session. Un champ invisible `siteWeb` sert de piège simple contre les robots :
il doit rester vide.

## Profils clients et photographes

Les deux profils utilisent la même table `users`. Les informations qui ne sont
pas utiles pour un type de compte sont enregistrées avec la valeur `NULL` :

- client : `AdresseFacturation` et `Societe` ;
- photographe : `NomPublic`, `Biographie`, `SiteWebPhotographe` et `Photo`.

La photo de profil du photographe peut être déposée par glisser-déposer ou
choisie depuis son appareil. Les formats JPG, PNG et WebP sont acceptés jusqu'à
2 Mo. Le serveur vérifie le contenu réel de l'image et lui attribue un nom
aléatoire avant de l'enregistrer dans `images/profils`.

La page `profil.php` affiche uniquement les champs du profil connecté, déjà
préremplis avec les valeurs enregistrées. L'adresse e-mail et le type de compte
sont visibles mais désactivés : ils ne peuvent pas être modifiés depuis cette
page. Le mot de passe peut être changé après saisie du mot de passe actuel.

Cette page est protégée par la connexion et un jeton CSRF. Pour une base
existante, exécuter une fois `BDDExport/migration_profils_utilisateurs.sql`,
puis `BDDExport/migration_gestion_profil.sql`.

## Crédits clients

Un client peut consulter son solde dans son profil et acheter des crédits depuis
`acheterCredits.php`. Le tarif est volontairement simple : **1 € = 1 crédit**.

Le paiement est une simulation pédagogique : aucune information bancaire n'est
demandée ou enregistrée. Après confirmation, le solde `Credit` est augmenté
directement en base. La page est réservée aux clients connectés et protège sa
requête POST avec un jeton CSRF. Pour une base existante, exécuter une fois
`BDDExport/migration_credits_clients.sql`.

## Abonnements clients

Le menu **Tarifs** ouvre la page `abonnements.php` pour les clients connectés.
Les formules sont simulées : aucun paiement réel ni donnée bancaire ne sont
utilisés.

- **Essai** : 0 €, 5 crédits, utilisable une seule fois ;
- **Découverte** : 9 €, 20 crédits et 20 % de remise ;
- **Pro** : 19 €, 60 crédits et 30 % de remise.

L'activation ajoute les crédits de la formule au solde et enregistre l'offre
active. Le renouvellement est manuel. Pour une base existante, exécuter une
fois `BDDExport/migration_abonnements_clients.sql`.

## Fonctionnalités à implémenter

Les éléments du menu qui ne sont pas encore développés ouvrent la page unique
`aFaire.php`. Cette page indique le rôle attendu, l'objectif de la
fonctionnalité et les étapes principales à développer. Elle vérifie aussi
l'habilitation de l'utilisateur : l'accès direct par l'URL est refusé lorsque
le rôle ne convient pas.

Les accès prévus sont les suivants :

- visiteurs : catalogue, recherche, promotions et informations de contact ;
- clients : achat de photos, panier, historique des achats et suppression du
  compte ;
- photographes : ajout et gestion des photos, suivi des ventes et suppression
  du compte ;
- administrateurs : gestion des utilisateurs, du catalogue, du contenu et des
  commandes.

Pour une base existante, exécuter une fois
`BDDExport/migration_fonctionnalites_a_faire.sql`.

## Mot de passe oublié

La page `motDePasseOublie.php` crée un lien à usage unique, valable une heure.
Seul le hash du jeton est conservé en base dans `password_reset_tokens`. La page
`reinitialiserMotDePasse.php` vérifie le lien, enregistre le nouveau hash de mot
de passe, puis supprime le jeton.

L'envoi utilise la fonction PHP `mail()`. Le serveur MAMP ou l'hébergeur doit
donc être configuré pour envoyer des e-mails avant la mise en production.


