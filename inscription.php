<?php

require_once __DIR__ . '/include/initialisation.inc.php';
require_once __DIR__ . '/include/securiteFormulaire.inc.php';

$valeurs = [
  'nom' => '',
  'prenom' => '',
  'mail' => '',
  'type' => 'client',
  'emailPromo' => false
];
$erreurs = [];
$jetonCsrf = creerJetonCsrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider']))
{
  $valeurs['nom'] = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
  $valeurs['prenom'] = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
  $valeurs['mail'] = is_string($_POST['mail'] ?? null) ? trim($_POST['mail']) : '';
  $valeurs['type'] = is_string($_POST['choixType'] ?? null) ? $_POST['choixType'] : '';
  $valeurs['emailPromo'] = isset($_POST['emailPromo']) && $_POST['emailPromo'] === '1';
  $motDePasse = is_string($_POST['motdepasse1'] ?? null) ? $_POST['motdepasse1'] : '';
  $confirmationMotDePasse = is_string($_POST['motdepasse2'] ?? null) ? $_POST['motdepasse2'] : '';

  if (!jetonCsrfValide($_POST['jetonCsrf'] ?? null))
  {
    $erreurs['general'] = 'Le formulaire a expiré. Rechargez la page et réessayez.';
  }

  if (!empty($_POST['siteWeb']))
  {
    $erreurs['general'] = 'La demande ne peut pas être traitée.';
  }

  if (!preg_match("/^[\\p{L}][\\p{L}' -]{0,29}$/u", $valeurs['prenom']))
  {
    $erreurs['prenom'] = 'Le prénom doit contenir entre 1 et 30 lettres, espaces, apostrophes ou tirets.';
  }

  if (!preg_match("/^[\\p{L}][\\p{L}' -]{0,29}$/u", $valeurs['nom']))
  {
    $erreurs['nom'] = 'Le nom doit contenir entre 1 et 30 lettres, espaces, apostrophes ou tirets.';
  }

  if (strlen($valeurs['mail']) > 50)
  {
    $erreurs['mail'] = 'L’adresse e-mail ne doit pas dépasser 50 caractères.';
  }
  elseif (!filter_var($valeurs['mail'], FILTER_VALIDATE_EMAIL))
  {
    $erreurs['mail'] = 'Vous devez fournir une adresse e-mail valide.';
  }

  if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $motDePasse))
  {
    $erreurs['motdepasse1'] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';
  }

  if ($motDePasse !== $confirmationMotDePasse)
  {
    $erreurs['motdepasse2'] = 'Les deux mots de passe ne sont pas identiques.';
  }

  if (!in_array($valeurs['type'], ['client', 'photographe'], true))
  {
    $erreurs['type'] = 'Vous devez choisir le type de compte.';
  }

  if ($erreurs === [] && $manager->emailExiste($valeurs['mail']))
  {
    $erreurs['mail'] = 'Cette adresse e-mail est déjà utilisée.';
  }

  if ($erreurs === [])
  {
    try
    {
      $user = new User([
        'Nom' => $valeurs['nom'],
        'Prenom' => $valeurs['prenom'],
        'Mail' => $valeurs['mail'],
        'Mdp' => $motDePasse,
        'Type' => $valeurs['type']
      ]);
      $manager->add($user, $valeurs['emailPromo']);

      $_SESSION['messageInscription'] = 'Votre compte a été créé. Vous pouvez maintenant vous connecter.';
      $_SESSION['emailInscription'] = $valeurs['mail'];
      header('Location: connexion.php');
      exit;
    }
    catch (PDOException $exception)
    {
      $erreurs['general'] = 'Impossible de créer le compte. Veuillez réessayer.';
    }
  }
}

if ($erreurs !== [])
{
  http_response_code(422);
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-5 mt-4">
  <?= generationEntete('Inscription', "Merci de remplir ce formulaire d'inscription.") ?>

  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8 col-xl-7">
      <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5">
          <h2 class="h4 mb-4">Vos informations</h2>
          <?php if (isset($erreurs['general'])) : ?>
            <div class="alert alert-danger" role="alert"><?= e($erreurs['general']) ?></div>
          <?php endif; ?>

          <form method="post" id="form" class="row g-3" novalidate>
            <input type="hidden" name="jetonCsrf" value="<?= e($jetonCsrf) ?>">
            <div class="d-none" aria-hidden="true">
              <label for="siteWeb">Ne pas remplir ce champ</label>
              <input type="text" name="siteWeb" id="siteWeb" tabindex="-1" autocomplete="off">
            </div>
            <div class="col-12 col-md-6">
              <label for="prenom" class="form-label">Prénom</label>
              <input type="text" class="form-control<?= isset($erreurs['prenom']) ? ' is-invalid' : '' ?>"
                name="prenom" id="prenom" value="<?= e($valeurs['prenom']) ?>"
                minlength="1" maxlength="30" placeholder="Votre prénom" required>
              <div class="invalid-feedback"><?= e($erreurs['prenom'] ?? 'Le prénom est obligatoire.') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="nom" class="form-label">Nom</label>
              <input type="text" class="form-control<?= isset($erreurs['nom']) ? ' is-invalid' : '' ?>"
                name="nom" id="nom" value="<?= e($valeurs['nom']) ?>"
                minlength="1" maxlength="30" placeholder="Votre nom" required>
              <div class="invalid-feedback"><?= e($erreurs['nom'] ?? 'Le nom est obligatoire.') ?></div>
            </div>

            <div class="col-12">
              <label for="email" class="form-label">Adresse électronique</label>
              <input type="email" class="form-control<?= isset($erreurs['mail']) ? ' is-invalid' : '' ?>"
                name="mail" id="email" value="<?= e($valeurs['mail']) ?>" placeholder="nom@exemple.fr" maxlength="50" required aria-describedby="emailHelp">
              <div id="emailHelp" class="form-text">Nous ne partagerons pas votre e-mail.</div>
              <div class="invalid-feedback"><?= e($erreurs['mail'] ?? 'Vous devez fournir une adresse e-mail valide.') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="motDePasse1" class="form-label">Mot de passe</label>
              <input type="password" class="form-control<?= isset($erreurs['motdepasse1']) ? ' is-invalid' : '' ?>"
                name="motdepasse1" id="motDePasse1"
                pattern="^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$" required aria-describedby="motDePasseAide">
              <div class="invalid-feedback"><?= e($erreurs['motdepasse1'] ?? 'Au moins 8 caractères, une majuscule, une minuscule et un chiffre.') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="motDePasse2" class="form-label">Confirmer le mot de passe</label>
              <input type="password" class="form-control<?= isset($erreurs['motdepasse2']) ? ' is-invalid' : '' ?>"
                name="motdepasse2" id="motDePasse2"
                pattern="^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$" required>
              <div class="invalid-feedback" id="motdepasseErreur"><?= e($erreurs['motdepasse2'] ?? '') ?></div>
            </div>
            <div class="col-12">
              <div id="motDePasseAide" class="form-text">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</div>
            </div>

            <fieldset class="col-12">
              <legend class="fs-6 mb-2">Type de compte</legend>
              <?php if (isset($erreurs['type'])) : ?>
                <p class="text-danger mb-2"><?= e($erreurs['type']) ?></p>
              <?php endif; ?>
              <div class="d-grid d-sm-flex gap-2">
                <input type="radio" class="btn-check" name="choixType" id="typeClient" value="client" autocomplete="off"<?= $valeurs['type'] === 'client' ? ' checked' : '' ?>>
                <label class="btn btn-outline-primary flex-fill py-2" for="typeClient">Client</label>
                <input type="radio" class="btn-check" name="choixType" id="typePhotographe" value="photographe" autocomplete="off"<?= $valeurs['type'] === 'photographe' ? ' checked' : '' ?>>
                <label class="btn btn-outline-primary flex-fill py-2" for="typePhotographe">Photographe</label>
              </div>
            </fieldset>

            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="emailPromo" id="emailPromo" value="1"<?= $valeurs['emailPromo'] ? ' checked' : '' ?>>
                <label class="form-check-label" for="emailPromo">
                  Oui, je veux recevoir des sources d’inspiration visuelles, des offres spéciales et autres communications par e-mail.
                </label>
              </div>
            </div>

            <div class="col-12 d-grid mt-2">
              <button type="submit" class="btn btn-primary btn-lg" name="valider" value="1">Créer mon compte</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
(function () {
  'use strict';

  var form = document.getElementById('form');

  form.addEventListener('submit', function (evenement) {
    var confirmation = document.getElementById('motDePasse2');
    var motDePasse = document.getElementById('motDePasse1');
    var erreurMotDePasse = document.getElementById('motdepasseErreur');

    if (form.checkValidity() === false || confirmation.value !== motDePasse.value) {
      evenement.preventDefault();
      evenement.stopPropagation();
    }

    if (confirmation.value !== motDePasse.value) {
      erreurMotDePasse.textContent = 'Les deux mots de passe ne sont pas identiques.';
      confirmation.classList.add('is-invalid');
    } else {
      erreurMotDePasse.textContent = '';
      confirmation.classList.remove('is-invalid');
    }

    form.classList.add('was-validated');
  }, false);
}());
</script>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
