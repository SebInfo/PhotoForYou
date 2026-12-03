<?php

require_once __DIR__ . '/include/initialisation.inc.php';
require_once __DIR__ . '/include/securiteFormulaire.inc.php';

if (empty($_SESSION['login']) || !isset($_SESSION['idUtilisateur']))
{
  header('Location: connexion.php');
  exit;
}

$utilisateur = $manager->getUtilisateurParId((int) $_SESSION['idUtilisateur']);

if ($utilisateur === false)
{
  header('Location: connexion.php');
  exit;
}

$typeCompte = strtolower($utilisateur->getType());

if (!in_array($typeCompte, ['client', 'photographe'], true))
{
  header('Location: membres.php');
  exit;
}

$valeurs = [
  'adresseFacturation' => (string) ($utilisateur->getAdresseFacturation() ?? ''),
  'societe' => (string) ($utilisateur->getSociete() ?? ''),
  'nomPublic' => (string) ($utilisateur->getNomPublic() ?? ''),
  'biographie' => (string) ($utilisateur->getBiographie() ?? ''),
  'siteWebPhotographe' => (string) ($utilisateur->getSiteWebPhotographe() ?? ''),
  'photo' => (string) ($utilisateur->getPhoto() ?? '')
];
$erreurs = [];
$jetonCsrf = creerJetonCsrf();
$messageSucces = $_SESSION['messageProfil'] ?? '';
unset($_SESSION['messageProfil']);

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  if (!jetonCsrfValide($_POST['jetonCsrf'] ?? null))
  {
    $erreurs['general'] = 'Le formulaire a expiré. Rechargez la page et réessayez.';
  }

  if ($typeCompte === 'client')
  {
    $valeurs['adresseFacturation'] = is_string($_POST['adresseFacturation'] ?? null) ? trim($_POST['adresseFacturation']) : '';
    $valeurs['societe'] = is_string($_POST['societe'] ?? null) ? trim($_POST['societe']) : '';

    if (mb_strlen($valeurs['adresseFacturation']) > 255)
    {
      $erreurs['adresseFacturation'] = 'L’adresse de facturation ne doit pas dépasser 255 caractères.';
    }

    if (mb_strlen($valeurs['societe']) > 100)
    {
      $erreurs['societe'] = 'Le nom de la société ne doit pas dépasser 100 caractères.';
    }
  }
  else
  {
    $valeurs['nomPublic'] = is_string($_POST['nomPublic'] ?? null) ? trim($_POST['nomPublic']) : '';
    $valeurs['biographie'] = is_string($_POST['biographie'] ?? null) ? trim($_POST['biographie']) : '';
    $valeurs['siteWebPhotographe'] = is_string($_POST['siteWebPhotographe'] ?? null) ? trim($_POST['siteWebPhotographe']) : '';
    $valeurs['photo'] = is_string($_POST['photo'] ?? null) ? trim($_POST['photo']) : '';

    if (mb_strlen($valeurs['nomPublic']) > 60)
    {
      $erreurs['nomPublic'] = 'Le nom public ne doit pas dépasser 60 caractères.';
    }

    if (mb_strlen($valeurs['biographie']) > 1000)
    {
      $erreurs['biographie'] = 'La biographie ne doit pas dépasser 1 000 caractères.';
    }

    if ($valeurs['siteWebPhotographe'] !== '' && (!filter_var($valeurs['siteWebPhotographe'], FILTER_VALIDATE_URL) || mb_strlen($valeurs['siteWebPhotographe']) > 255))
    {
      $erreurs['siteWebPhotographe'] = 'Le site web doit être une adresse valide de 255 caractères maximum.';
    }

    if ($valeurs['photo'] !== '' && (!preg_match('#^[a-zA-Z0-9_./-]+$#', $valeurs['photo']) || str_contains($valeurs['photo'], '..') || mb_strlen($valeurs['photo']) > 145))
    {
      $erreurs['photo'] = 'Le chemin de la photo doit être relatif, sans espaces ni "..", et limité à 145 caractères.';
    }
  }

  if ($erreurs === [])
  {
    if ($typeCompte === 'client')
    {
      $utilisateur->hydrate([
        'AdresseFacturation' => $valeurs['adresseFacturation'] !== '' ? $valeurs['adresseFacturation'] : null,
        'Societe' => $valeurs['societe'] !== '' ? $valeurs['societe'] : null,
        'NomPublic' => null,
        'Biographie' => null,
        'SiteWebPhotographe' => null,
        'Photo' => null
      ]);
    }
    else
    {
      $utilisateur->hydrate([
        'AdresseFacturation' => null,
        'Societe' => null,
        'NomPublic' => $valeurs['nomPublic'] !== '' ? $valeurs['nomPublic'] : null,
        'Biographie' => $valeurs['biographie'] !== '' ? $valeurs['biographie'] : null,
        'SiteWebPhotographe' => $valeurs['siteWebPhotographe'] !== '' ? $valeurs['siteWebPhotographe'] : null,
        'Photo' => $valeurs['photo'] !== '' ? $valeurs['photo'] : null
      ]);
    }

    $manager->mettreAJourProfil($utilisateur);
    $_SESSION['messageProfil'] = 'Votre profil a été enregistré.';
    header('Location: profil.php');
    exit;
  }
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete('Mon profil', 'Complétez les informations utiles à votre compte.') ?>

  <div class="card shadow-sm">
    <div class="card-body p-4">
      <?php if ($messageSucces !== '') : ?>
        <div class="alert alert-success" role="status"><?= e($messageSucces) ?></div>
      <?php endif; ?>

      <?php if (isset($erreurs['general'])) : ?>
        <div class="alert alert-danger" role="alert"><?= e($erreurs['general']) ?></div>
      <?php endif; ?>

      <p class="text-body-secondary">Compte <?= e($typeCompte) ?> : seuls les champs utiles à ce profil sont proposés.</p>

      <form method="post" novalidate>
        <input type="hidden" name="jetonCsrf" value="<?= e($jetonCsrf) ?>">

        <?php if ($typeCompte === 'client') : ?>
          <div class="mb-3">
            <label for="adresseFacturation" class="form-label">Adresse de facturation</label>
            <textarea class="form-control<?= isset($erreurs['adresseFacturation']) ? ' is-invalid' : '' ?>" name="adresseFacturation" id="adresseFacturation" rows="3" maxlength="255"><?= e($valeurs['adresseFacturation']) ?></textarea>
            <?php if (isset($erreurs['adresseFacturation'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['adresseFacturation']) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label for="societe" class="form-label">Société <span class="text-body-secondary">(facultatif)</span></label>
            <input type="text" class="form-control<?= isset($erreurs['societe']) ? ' is-invalid' : '' ?>" name="societe" id="societe" value="<?= e($valeurs['societe']) ?>" maxlength="100">
            <?php if (isset($erreurs['societe'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['societe']) ?></div>
            <?php endif; ?>
          </div>
        <?php else : ?>
          <div class="mb-3">
            <label for="nomPublic" class="form-label">Nom public</label>
            <input type="text" class="form-control<?= isset($erreurs['nomPublic']) ? ' is-invalid' : '' ?>" name="nomPublic" id="nomPublic" value="<?= e($valeurs['nomPublic']) ?>" maxlength="60">
            <?php if (isset($erreurs['nomPublic'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['nomPublic']) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label for="biographie" class="form-label">Biographie</label>
            <textarea class="form-control<?= isset($erreurs['biographie']) ? ' is-invalid' : '' ?>" name="biographie" id="biographie" rows="5" maxlength="1000"><?= e($valeurs['biographie']) ?></textarea>
            <?php if (isset($erreurs['biographie'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['biographie']) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label for="siteWebPhotographe" class="form-label">Site web</label>
            <input type="url" class="form-control<?= isset($erreurs['siteWebPhotographe']) ? ' is-invalid' : '' ?>" name="siteWebPhotographe" id="siteWebPhotographe" value="<?= e($valeurs['siteWebPhotographe']) ?>" maxlength="255" placeholder="https://www.exemple.fr">
            <?php if (isset($erreurs['siteWebPhotographe'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['siteWebPhotographe']) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label for="photo" class="form-label">Chemin de la photo de profil</label>
            <input type="text" class="form-control<?= isset($erreurs['photo']) ? ' is-invalid' : '' ?>" name="photo" id="photo" value="<?= e($valeurs['photo']) ?>" maxlength="145" placeholder="images/profils/mon-portrait.jpg">
            <div class="form-text">L’envoi de fichier sera ajouté plus tard. Indiquez pour l’instant un chemin relatif vers une image du site.</div>
            <?php if (isset($erreurs['photo'])) : ?>
              <div class="invalid-feedback"><?= e($erreurs['photo']) ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">Enregistrer mon profil</button>
      </form>
    </div>
  </div>
</main>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
