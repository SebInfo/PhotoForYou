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

$nombreCredits = 10;
$erreurs = [];
$jetonCsrf = creerJetonCsrf();
$messageSucces = $_SESSION['messageCredits'] ?? '';
unset($_SESSION['messageCredits']);

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  $valeurPostee = $_POST['nombreCredits'] ?? null;

  if (!jetonCsrfValide($_POST['jetonCsrf'] ?? null))
  {
    $erreurs['general'] = 'Le formulaire a expiré. Rechargez la page et réessayez.';
  }

  if (!is_string($valeurPostee) || !ctype_digit($valeurPostee))
  {
    $erreurs['nombreCredits'] = 'Vous devez choisir un nombre entier de crédits.';
  }
  else
  {
    $nombreCredits = (int) $valeurPostee;

    if ($nombreCredits < 1 || $nombreCredits > 1000)
    {
      $erreurs['nombreCredits'] = 'Vous pouvez acheter entre 1 et 1 000 crédits.';
    }
  }

  if (($_POST['confirmationPaiement'] ?? '') !== '1')
  {
    $erreurs['confirmationPaiement'] = 'Vous devez confirmer la simulation du paiement.';
  }

  if ($erreurs === [])
  {
    $manager->ajouterCredits($utilisateur->getId(), $nombreCredits);
    $_SESSION['messageCredits'] = 'Paiement fictif validé : ' . $nombreCredits . ' € ajoutés à votre solde, soit ' . $nombreCredits . ' crédits.';
    header('Location: acheterCredits.php');
    exit;
  }

  http_response_code(422);
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete('Acheter des crédits', '1 € correspond à 1 crédit.') ?>

  <div class="row justify-content-center g-4">
    <div class="col-12 col-lg-4">
      <section class="card border-primary shadow-sm h-100">
        <div class="card-body text-center d-flex flex-column justify-content-center">
          <p class="text-body-secondary mb-2">Votre solde actuel</p>
          <p class="display-4 fw-bold text-primary mb-1"><?= (int) $utilisateur->getCredit() ?></p>
          <p class="mb-0">crédit<?= (int) $utilisateur->getCredit() > 1 ? 's' : '' ?></p>
        </div>
      </section>
    </div>

    <div class="col-12 col-lg-8">
      <section class="card shadow-sm h-100">
        <div class="card-body p-4">
          <div class="alert alert-info" role="note">
            <strong>Mode démonstration :</strong> aucun paiement réel ni donnée bancaire ne sont demandés.
          </div>

          <?php if ($messageSucces !== '') : ?>
            <div class="alert alert-success" role="status"><?= e($messageSucces) ?></div>
          <?php endif; ?>

          <?php if (isset($erreurs['general'])) : ?>
            <div class="alert alert-danger" role="alert"><?= e($erreurs['general']) ?></div>
          <?php endif; ?>

          <form method="post" id="formCredits" novalidate>
            <input type="hidden" name="jetonCsrf" value="<?= e($jetonCsrf) ?>">
            <div class="row g-3 align-items-end">
              <div class="col-12 col-md-6">
                <label for="nombreCredits" class="form-label">Nombre de crédits</label>
                <div class="input-group">
                  <input type="number" class="form-control<?= isset($erreurs['nombreCredits']) ? ' is-invalid' : '' ?>" name="nombreCredits" id="nombreCredits" value="<?= $nombreCredits ?>" min="1" max="1000" step="1" required>
                  <span class="input-group-text">crédits</span>
                  <?php if (isset($erreurs['nombreCredits'])) : ?>
                    <div class="invalid-feedback"><?= e($erreurs['nombreCredits']) ?></div>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="rounded-3 bg-body-tertiary p-3">
                  <span class="d-block text-body-secondary small">Montant du paiement fictif</span>
                  <strong class="fs-3"><span id="montantPaiement"><?= $nombreCredits ?></span> €</strong>
                </div>
              </div>
            </div>

            <div class="form-check mt-4">
              <input class="form-check-input<?= isset($erreurs['confirmationPaiement']) ? ' is-invalid' : '' ?>" type="checkbox" name="confirmationPaiement" id="confirmationPaiement" value="1" required>
              <label class="form-check-label" for="confirmationPaiement">
                Je confirme vouloir simuler ce paiement.
              </label>
              <?php if (isset($erreurs['confirmationPaiement'])) : ?>
                <div class="invalid-feedback"><?= e($erreurs['confirmationPaiement']) ?></div>
              <?php endif; ?>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
              <button type="submit" class="btn btn-primary" id="boutonPaiement">Simuler le paiement de <?= $nombreCredits ?> €</button>
              <a class="btn btn-outline-secondary" href="profil.php">Retour au profil</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>
</main>

<script>
(function () {
  'use strict';

  var champCredits = document.getElementById('nombreCredits');
  var montantPaiement = document.getElementById('montantPaiement');
  var boutonPaiement = document.getElementById('boutonPaiement');

  function mettreAJourMontant() {
    var nombreCredits = parseInt(champCredits.value, 10);
    var montant = Number.isNaN(nombreCredits) || nombreCredits < 0 ? 0 : nombreCredits;

    montantPaiement.textContent = montant;
    boutonPaiement.textContent = 'Simuler le paiement de ' + montant + ' €';
  }

  champCredits.addEventListener('input', mettreAJourMontant);
}());
</script>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
