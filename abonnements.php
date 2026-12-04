<?php

require_once __DIR__ . '/include/initialisation.inc.php';
require_once __DIR__ . '/include/securiteFormulaire.inc.php';

if (empty($_SESSION['login']) || !isset($_SESSION['idUtilisateur']))
{
  header('Location: connexion.php');
  exit;
}

$utilisateur = $manager->getUtilisateurParId((int) $_SESSION['idUtilisateur']);

if ($utilisateur === false || strtolower($utilisateur->getType()) !== 'client')
{
  header('Location: membres.php');
  exit;
}

$offres = [
  'essai' => [
    'nom' => 'Essai',
    'prix' => 0,
    'credits' => 5,
    'remise' => 0,
    'description' => 'Pour découvrir le service une première fois.'
  ],
  'decouverte' => [
    'nom' => 'Découverte',
    'prix' => 9,
    'credits' => 20,
    'remise' => 20,
    'description' => 'Une formule simple pour commencer.'
  ],
  'pro' => [
    'nom' => 'Pro',
    'prix' => 19,
    'credits' => 60,
    'remise' => 30,
    'description' => 'La formule avec le plus de crédits.'
  ]
];
$choix = 'decouverte';

if (is_string($_GET['offre'] ?? null) && isset($offres[$_GET['offre']]))
{
  $choix = $_GET['offre'];
}
$erreurs = [];
$jetonCsrf = creerJetonCsrf();
$messageSucces = $_SESSION['messageAbonnement'] ?? '';
unset($_SESSION['messageAbonnement']);

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  $choixPoste = $_POST['abonnement'] ?? null;

  if (!jetonCsrfValide($_POST['jetonCsrf'] ?? null))
  {
    $erreurs['general'] = 'Le formulaire a expiré. Rechargez la page et réessayez.';
  }

  if (!is_string($choixPoste) || !isset($offres[$choixPoste]))
  {
    $erreurs['abonnement'] = 'Vous devez choisir une offre.';
  }
  else
  {
    $choix = $choixPoste;
  }

  if ($choix === 'essai' && $utilisateur->getEssaiUtilise())
  {
    $erreurs['abonnement'] = 'L’offre Essai a déjà été utilisée pour ce compte.';
  }

  if (($_POST['confirmationPaiement'] ?? '') !== '1')
  {
    $erreurs['confirmationPaiement'] = 'Vous devez confirmer la simulation du paiement.';
  }

  if ($erreurs === [])
  {
    $offre = $offres[$choix];
    $activationReussie = $manager->activerAbonnement(
      $utilisateur->getId(),
      $choix,
      $offre['credits'],
      $choix === 'essai'
    );

    if ($activationReussie)
    {
      $_SESSION['messageAbonnement'] = 'Abonnement ' . $offre['nom'] . ' activé : ' . $offre['credits'] . ' crédits ajoutés à votre solde.';
      header('Location: abonnements.php');
      exit;
    }

    $erreurs['abonnement'] = 'L’offre Essai a déjà été utilisée pour ce compte.';
  }

  http_response_code(422);
}

$abonnementActif = $utilisateur->getAbonnement();
$offreActive = is_string($abonnementActif) && isset($offres[$abonnementActif]) ? $offres[$abonnementActif] : null;

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete('Tarifs et abonnements', 'Choisissez une formule adaptée à vos besoins.') ?>

  <div class="row justify-content-center">
    <div class="col-12 col-xl-10">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 rounded-3 bg-primary-subtle p-3 mb-4">
        <div>
          <span class="d-block text-body-secondary small">Votre solde</span>
          <strong class="fs-3 text-primary"><?= (int) $utilisateur->getCredit() ?> crédit<?= (int) $utilisateur->getCredit() > 1 ? 's' : '' ?></strong>
        </div>
        <a class="btn btn-primary" href="acheterCredits.php">Acheter seulement des crédits</a>
      </div>

      <?php if ($offreActive !== null) : ?>
        <div class="alert alert-success" role="status">
          Abonnement actif : <strong><?= e($offreActive['nom']) ?></strong>
          <?php if ($utilisateur->getDateDebutAbonnement() !== null) : ?>
            depuis le <?= e($utilisateur->getDateDebutAbonnement()) ?>.
          <?php endif; ?>
          Le renouvellement est manuel.
        </div>
      <?php endif; ?>

      <?php if ($messageSucces !== '') : ?>
        <div class="alert alert-success" role="status"><?= e($messageSucces) ?></div>
      <?php endif; ?>

      <?php if (isset($erreurs['general'])) : ?>
        <div class="alert alert-danger" role="alert"><?= e($erreurs['general']) ?></div>
      <?php endif; ?>

      <div class="alert alert-info" role="note">
        <strong>Mode démonstration :</strong> aucun paiement réel ni donnée bancaire ne sont demandés. Le renouvellement est manuel.
      </div>

      <form method="post" novalidate>
        <input type="hidden" name="jetonCsrf" value="<?= e($jetonCsrf) ?>">
        <div class="row row-cols-1 row-cols-md-3 g-4">
          <?php foreach ($offres as $code => $offre) : ?>
            <?php $essaiIndisponible = $code === 'essai' && $utilisateur->getEssaiUtilise(); ?>
            <div class="col">
              <article class="card h-100<?= $choix === $code ? ' border-primary shadow-sm' : '' ?><?= $essaiIndisponible ? ' opacity-50' : '' ?>">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h2 class="h5 mb-0"><?= e($offre['nom']) ?></h2>
                  <?php if ($essaiIndisponible) : ?>
                    <span class="badge text-bg-secondary">Déjà utilisé</span>
                  <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                  <p class="display-6 fw-bold mb-0"><?= $offre['prix'] ?> € <span class="fs-6 fw-normal text-body-secondary">/ activation</span></p>
                  <p class="text-body-secondary mt-2"><?= e($offre['description']) ?></p>
                  <ul class="list-unstyled mb-4">
                    <li><?= $offre['credits'] ?> crédits ajoutés</li>
                    <li><?= $offre['remise'] ?> % de remise sur les photos</li>
                  </ul>
                  <div class="form-check mt-auto">
                    <input class="form-check-input" type="radio" name="abonnement" id="abonnement-<?= e($code) ?>" value="<?= e($code) ?>"<?= $choix === $code && !$essaiIndisponible ? ' checked' : '' ?><?= $essaiIndisponible ? ' disabled' : '' ?>>
                    <label class="form-check-label fw-semibold" for="abonnement-<?= e($code) ?>">Choisir cette offre</label>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (isset($erreurs['abonnement'])) : ?>
          <p class="text-danger mt-3 mb-0"><?= e($erreurs['abonnement']) ?></p>
        <?php endif; ?>

        <div class="form-check mt-4">
          <input class="form-check-input<?= isset($erreurs['confirmationPaiement']) ? ' is-invalid' : '' ?>" type="checkbox" name="confirmationPaiement" id="confirmationPaiement" value="1" required>
          <label class="form-check-label" for="confirmationPaiement">Je confirme vouloir simuler le paiement de cette offre.</label>
          <?php if (isset($erreurs['confirmationPaiement'])) : ?>
            <div class="invalid-feedback"><?= e($erreurs['confirmationPaiement']) ?></div>
          <?php endif; ?>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
          <button type="submit" class="btn btn-primary">Simuler l’activation de l’abonnement</button>
          <a class="btn btn-outline-secondary" href="profil.php">Retour au profil</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
