<?php
require_once __DIR__ . '/include/initialisation.inc.php';

$messageInscription = $_SESSION['messageInscription'] ?? '';
$emailInscription = $_SESSION['emailInscription'] ?? '';
unset($_SESSION['messageInscription'], $_SESSION['emailInscription']);

if (isset($_POST['identifier']))
{
  if ($utilisateur=$manager->getUser($_POST['mail']))
  {

    if (password_verify($_POST['motdepasse'], $utilisateur->getMdp()))
    {
      session_regenerate_id(true);
      $_SESSION['login'] = true;
      $_SESSION['idUtilisateur'] = $utilisateur->getId();
      $_SESSION['NomUtilisateur'] = $utilisateur->getPrenom();
      $_SESSION['habilitation'] = obtenirHabilitation($utilisateur->getType());
      header('Location: membres.php');
      exit;
    }
    else
    {
      header('Location: index.php');
      exit;
    }
  }
}

include __DIR__ . '/include/entete.inc.php';
?>
	<main class="container py-4">
  <?php echo generationEntete("Connexion ", "Merci de vous identifier") ?>
    <div class="card shadow-sm">
      <div class="card-body p-4">
    <?php if ($messageInscription !== '') : ?>
      <div class="alert alert-success" role="status"><?= e($messageInscription) ?></div>
    <?php endif; ?>
    <form method="post" id="formId"  novalidate>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label for="email">Adresse électronique : </label>
          <input type="email" class= "form-control 
          <?php 
          if (isset($_POST['identifier']))
          {
            if (!$manager->getUser($_POST['mail'])) { echo " is-invalid"; } else  { echo " is-valid"; } 
          } 
          else
          {
            echo " is-valid";
          } 
          ?>
          " name="mail" id="email" value="<?= e($emailInscription) ?>" placeholder="E-mail" required>
          <div class="invalid-feedback">
             <?php 
                if (isset($_POST['identifier']) && (!$manager->getUser($_POST['mail'])))
                {
                  echo " Le mail n'existe pas dans la base";  
                } 
                elseif (!isset($_POST['identifier']))
                {
                  echo " Vous devez fournir un mail valide";
                }
             ?>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label for="motDePasse1">Mot de passe :</label>
          <input type="password" class="form-control" name="motdepasse" required>
        </div>
        <div class="invalid-feedback">
            Vous devez fournir un mot de passe.
        </div>
      </div>
      <input type="submit" value="Valider" class="btn btn-primary" name="identifier" />
      <p class="mt-3"><a href="motDePasseOublie.php">Mot de passe oublié ?</a></p>
    </form>
      </div>
    </div>
	</main>
  <script>
  (function() {
    "use strict"
    window.addEventListener("load", function() {
      var form = document.getElementById("formId")
      form.addEventListener("submit", function(event) {
        if (form.checkValidity() == false) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add("was-validated")
      }, false)
    }, false)
  }())
  </script>

  <?php
    include ("include/piedDePage.inc.php");
  ?>
