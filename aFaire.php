<?php

require_once __DIR__ . '/include/initialisation.inc.php';

$fonction = is_string($_GET['f'] ?? null) ? $_GET['f'] : '';
$fonctionnalites = [
  'catalogue' => [
    'titre' => 'Catalogue de photos',
    'roles' => 'ACPV',
    'objectif' => 'Présenter les photos publiées, classées par catégories.',
    'attendus' => ['Afficher les photos disponibles.', 'Permettre de consulter une fiche photo.', 'Masquer les photos déjà vendues.']
  ],
  'achat-photos' => [
    'titre' => 'Acheter des photos',
    'roles' => 'C',
    'objectif' => 'Permettre au client d’acheter une photo avec son solde de crédits.',
    'attendus' => ['Vérifier le solde disponible.', 'Déduire les crédits après confirmation.', 'Retirer une photo exclusive du catalogue après sa vente.']
  ],
  'ajout-photo' => [
    'titre' => 'Ajouter une photo',
    'roles' => 'P',
    'objectif' => 'Permettre au photographe de proposer une nouvelle photo à la vente.',
    'attendus' => ['Téléverser une image et ses informations.', 'Définir une catégorie et un prix en crédits.', 'Ajouter un filigrane avant la publication.']
  ],
  'recherche' => [
    'titre' => 'Rechercher des photos',
    'roles' => 'ACPV',
    'objectif' => 'Rechercher des photos avec des critères simples ou avancés.',
    'attendus' => ['Rechercher par mot-clé.', 'Filtrer par catégorie ou par prix.', 'Afficher une liste de résultats paginée.']
  ],
  'promotions' => [
    'titre' => 'Promotions et photos vedettes',
    'roles' => 'ACPV',
    'objectif' => 'Mettre en avant une sélection de photos et les promotions en cours.',
    'attendus' => ['Afficher les photos en promotion.', 'Présenter les photos vedettes.', 'Permettre à l’administrateur de choisir cette sélection.']
  ],
  'panier' => [
    'titre' => 'Panier',
    'roles' => 'C',
    'objectif' => 'Préparer plusieurs achats avant de les confirmer.',
    'attendus' => ['Ajouter ou retirer une photo du panier.', 'Calculer le coût total en crédits.', 'Confirmer la commande après vérification du solde.']
  ],
  'mes-achats' => [
    'titre' => 'Mes achats',
    'roles' => 'C',
    'objectif' => 'Donner accès aux photos déjà achetées par le client.',
    'attendus' => ['Afficher l’historique des commandes.', 'Permettre le téléchargement des photos achetées.', 'Conserver les informations de chaque achat.']
  ],
  'mes-photos' => [
    'titre' => 'Mes photos et mes ventes',
    'roles' => 'P',
    'objectif' => 'Permettre au photographe de gérer ses publications et suivre ses ventes.',
    'attendus' => ['Modifier ou retirer une photo publiée.', 'Consulter les ventes réalisées.', 'Visualiser les crédits obtenus.']
  ],
  'contact' => [
    'titre' => 'Nous contacter',
    'roles' => 'ACPV',
    'objectif' => 'Permettre à un visiteur ou un membre d’envoyer un message.',
    'attendus' => ['Afficher les coordonnées de PhotoForYou.', 'Proposer un formulaire de contact sécurisé.', 'Informer l’utilisateur après l’envoi du message.']
  ],
  'emplacement' => [
    'titre' => 'Nous trouver',
    'roles' => 'ACPV',
    'objectif' => 'Présenter l’emplacement et les informations d’accès à l’entreprise.',
    'attendus' => ['Afficher l’adresse.', 'Intégrer une carte.', 'Indiquer les horaires et moyens de contact.']
  ],
  'gestion-utilisateurs' => [
    'titre' => 'Gestion des utilisateurs',
    'roles' => 'A',
    'objectif' => 'Permettre à l’administrateur de gérer les comptes.',
    'attendus' => ['Lister les utilisateurs.', 'Consulter, modifier ou supprimer un compte.', 'Contrôler les habilitations.']
  ],
  'gestion-catalogue' => [
    'titre' => 'Gestion du catalogue',
    'roles' => 'A',
    'objectif' => 'Permettre à l’administrateur de contrôler les photos mises en vente.',
    'attendus' => ['Valider ou retirer une photo.', 'Gérer les catégories.', 'Suivre les photos exclusives vendues.']
  ],
  'gestion-contenu' => [
    'titre' => 'Gestion du contenu',
    'roles' => 'A',
    'objectif' => 'Permettre à l’administrateur de gérer les contenus visibles sur le site.',
    'attendus' => ['Choisir les photos vedettes.', 'Gérer les promotions.', 'Mettre à jour les informations publiques.']
  ],
  'gestion-commandes' => [
    'titre' => 'Gestion des commandes',
    'roles' => 'A',
    'objectif' => 'Permettre à l’administrateur de suivre les achats réalisés.',
    'attendus' => ['Lister les commandes.', 'Consulter le détail d’une commande.', 'Suivre les crédits dépensés et attribués.']
  ],
  'suppression-compte' => [
    'titre' => 'Supprimer mon profil',
    'roles' => 'CP',
    'objectif' => 'Permettre à un client ou un photographe de fermer son compte.',
    'attendus' => ['Demander une confirmation explicite.', 'Prévenir la perte des crédits.', 'Retirer les photos publiées pour un photographe.']
  ]
];

$habilitation = $_SESSION['habilitation'] ?? 'V';

if (!in_array($habilitation, ['A', 'C', 'P', 'V'], true))
{
  $habilitation = 'V';
}

if (!isset($fonctionnalites[$fonction]))
{
  http_response_code(404);
  include __DIR__ . '/include/entete.inc.php';
  ?>
  <main class="container py-4">
    <div class="alert alert-warning" role="alert">Cette fonctionnalité n’existe pas.</div>
  </main>
  <?php include __DIR__ . '/include/piedDePage.inc.php';
  exit;
}

$definition = $fonctionnalites[$fonction];

if (!str_contains($definition['roles'], $habilitation))
{
  http_response_code(403);
  include __DIR__ . '/include/entete.inc.php';
  ?>
  <main class="container py-4">
    <div class="alert alert-danger" role="alert">Accès interdit pour votre type de compte.</div>
  </main>
  <?php include __DIR__ . '/include/piedDePage.inc.php';
  exit;
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete($definition['titre'], $definition['objectif']) ?>

  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <section class="card border-warning shadow-sm">
        <div class="card-body p-4">
          <span class="badge text-bg-warning mb-3">À implémenter</span>
          <h2 class="h4">Cette page devra permettre de :</h2>
          <ul class="mb-4">
            <?php foreach ($definition['attendus'] as $attendu) : ?>
              <li><?= e($attendu) ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn btn-primary" href="index.php">Retour à l’accueil</a>
        </div>
      </section>
    </div>
  </div>
</main>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
