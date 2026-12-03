<?php

/**
 * Retourne le jeton CSRF associé à la session courante.
 *
 * @return string Jeton à placer dans les formulaires POST.
 */
function creerJetonCsrf(): string
{
  if (!isset($_SESSION['jetonCsrf']) || !is_string($_SESSION['jetonCsrf']))
  {
    $_SESSION['jetonCsrf'] = bin2hex(random_bytes(32));
  }

  return $_SESSION['jetonCsrf'];
}

/**
 * Vérifie que le jeton reçu correspond à celui de la session.
 *
 * @param mixed $jeton Jeton envoyé par le formulaire.
 * @return bool True si le jeton est valide.
 */
function jetonCsrfValide($jeton): bool
{
  return is_string($jeton)
    && isset($_SESSION['jetonCsrf'])
    && is_string($_SESSION['jetonCsrf'])
    && hash_equals($_SESSION['jetonCsrf'], $jeton);
}
