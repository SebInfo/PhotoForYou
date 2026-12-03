<?php

require_once __DIR__ . '/include/initialisation.inc.php';

$selector = is_string($_GET['selector'] ?? null) ? $_GET['selector'] : '';
$token = is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
$erreurs = [];
$message = '';
$idUtilisateur = $manager->getUtilisateurParJeton($selector, $token);

if ($idUtilisateur === false)
{
  $erreurs['general'] = 'Ce lien de réinitialisation est invalide ou expiré.';
}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  $motDePasse = is_string($_POST['motdepasse1'] ?? null) ? $_POST['motdepasse1'] : '';
  $confirmationMotDePasse = is_string($_POST['motdepasse2'] ?? null) ? $_POST['motdepasse2'] : '';

  if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $motDePasse))
  {
    $erreurs['motdepasse1'] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';
  }

  if ($motDePasse !== $confirmationMotDePasse)
  {
    $erreurs['motdepasse2'] = 'Les deux mots de passe ne sont pas identiques.';
  }

  if ($erreurs === [])
  {
    $manager->reinitialiserMotDePasse($idUtilisateur, $motDePasse);
    $message = 'Votre mot de passe a été modifié. Vous pouvez maintenant vous identifier.';
  }
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete('Nouveau mot de passe', 'Choisissez un nouveau mot de passe sécurisé.') ?>

  <div class="card shadow-sm">
    <div class="card-body p-4">
    <?php if (isset($erreurs['general'])) : ?>
      <div class="alert alert-danger" role="alert"><?= e($erreurs['general']) ?></div>
    <?php elseif ($message !== '') : ?>
      <div class="alert alert-success" role="alert"><?= e($message) ?></div>
    <?php else : ?>
      <form method="post">
        <div class="mb-3">
          <label for="motDePasse1">Nouveau mot de passe</label>
          <input type="password" class="form-control<?= isset($erreurs['motdepasse1']) ? ' is-invalid' : '' ?>"
            name="motdepasse1" id="motDePasse1" required>
          <?php if (isset($erreurs['motdepasse1'])) : ?>
            <div class="invalid-feedback"><?= e($erreurs['motdepasse1']) ?></div>
          <?php endif; ?>
        </div>
        <div class="mb-3">
          <label for="motDePasse2">Confirmation du mot de passe</label>
          <input type="password" class="form-control<?= isset($erreurs['motdepasse2']) ? ' is-invalid' : '' ?>"
            name="motdepasse2" id="motDePasse2" required>
          <?php if (isset($erreurs['motdepasse2'])) : ?>
            <div class="invalid-feedback"><?= e($erreurs['motdepasse2']) ?></div>
          <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Modifier le mot de passe</button>
      </form>
    <?php endif; ?>
    </div>
  </div>
</main>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
