<?php

require_once __DIR__ . '/include/initialisation.inc.php';

$mail = '';
$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  $mail = is_string($_POST['mail'] ?? null) ? trim($_POST['mail']) : '';

  if (!filter_var($mail, FILTER_VALIDATE_EMAIL))
  {
    $erreur = 'Vous devez fournir une adresse e-mail valide.';
  }
  else
  {
    $jeton = $manager->creerJetonReinitialisation($mail);

    if ($jeton !== null)
    {
      $urlBase = require __DIR__ . '/config/local.php';

      if (!is_string($urlBase['url_base'] ?? null) || $urlBase['url_base'] === '')
      {
        error_log('URL de base manquante dans config/local.php : e-mail de réinitialisation non envoyé.');
      }
      else
      {
        $lien = rtrim($urlBase['url_base'], '/') . '/reinitialiserMotDePasse.php?selector=' . rawurlencode($jeton['selector']) . '&token=' . rawurlencode($jeton['token']);
        $sujet = 'Réinitialisation du mot de passe PhotoForYou';
        $contenu = "Pour choisir un nouveau mot de passe, ouvrez ce lien dans l'heure :\n\n" . $lien;

        if (!mail($mail, $sujet, $contenu))
        {
          error_log('Échec de l’envoi de l’e-mail de réinitialisation PhotoForYou.');
        }
      }
    }

    $message = 'Si cette adresse correspond à un compte, un e-mail de réinitialisation vient d’être envoyé.';
  }
}

include __DIR__ . '/include/entete.inc.php';
?>

<main class="container py-4">
  <?= generationEntete('Mot de passe oublié', 'Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.') ?>

  <div class="card shadow-sm">
    <div class="card-body p-4">
    <?php if ($message !== '') : ?>
      <div class="alert alert-success" role="alert"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label for="email">Adresse électronique</label>
        <input type="email" class="form-control<?= $erreur !== '' ? ' is-invalid' : '' ?>"
          name="mail" id="email" value="<?= e($mail) ?>" required>
        <?php if ($erreur !== '') : ?>
          <div class="invalid-feedback"><?= e($erreur) ?></div>
        <?php endif; ?>
      </div>
      <button type="submit" class="btn btn-primary">Envoyer le lien</button>
    </form>
    </div>
  </div>
</main>

<?php include __DIR__ . '/include/piedDePage.inc.php'; ?>
