<?php

/**
 * Échappe un texte avant son affichage dans une page HTML.
 *
 * @param string $texte Texte à afficher.
 * @return string Texte sans interprétation HTML.
 */
function e(string $texte): string
{
  return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/**
 * Retourne le code d'habilitation correspondant au type d'un utilisateur.
 *
 * A : administrateur, C : client, P : photographe, V : visiteur.
 *
 * @param string $typeUtilisateur Type enregistré dans la table users.
 * @return string Code utilisé par la table menu.
 */
function obtenirHabilitation(string $typeUtilisateur): string
{
  $habilitations = [
    'administrateur' => 'A',
    'admin' => 'A',
    'client' => 'C',
    'photographe' => 'P'
  ];

  $typeUtilisateur = strtolower($typeUtilisateur);

  return $habilitations[$typeUtilisateur] ?? 'V';
}

/**
 * Organise une liste de menus selon leur identifiant hiérarchique.
 *
 * Par exemple, 12 est enfant de 1 et 123 est enfant de 12.
 *
 * @param array $menus Menus récupérés dans la base de données.
 * @param string $idParent Identifiant du menu parent.
 * @return array Menus enrichis de leurs sous-menus.
 */
function organiserMenus(array $menus, string $idParent = ''): array
{
  $menusEnfants = [];
  $tailleIdEnfant = strlen($idParent) + 1;

  foreach ($menus as $menu)
  {
    $idMenu = (string) $menu['idMenu'];

    if (strlen($idMenu) === $tailleIdEnfant && substr($idMenu, 0, strlen($idParent)) === $idParent)
    {
      $menu['sousMenus'] = organiserMenus($menus, $idMenu);
      $menusEnfants[] = $menu;
    }
  }

  return $menusEnfants;
}

/**
 * Génère les éléments d'un sous-menu Bootstrap.
 *
 * @param array $menus Sous-menus à afficher.
 * @return string Code HTML des sous-menus.
 */
function afficherSousMenus(array $menus): string
{
  $html = '';

  foreach ($menus as $menu)
  {
    $nomMenu = e($menu['nomMenu']);
    $lien = trim((string) $menu['Lien']);
    $sousMenus = $menu['sousMenus'];

    if ($sousMenus !== [])
    {
      $html .= '<div class="dropdown-submenu">';
      $html .= '<button class="dropdown-item dropdown-toggle" type="button">' . $nomMenu . '</button>';
      $html .= '<div class="dropdown-menu">' . afficherSousMenus($sousMenus) . '</div>';
      $html .= '</div>';
    }
    elseif ($lien === '')
    {
      $html .= '<span class="dropdown-item disabled">' . $nomMenu . '</span>';
    }
    else
    {
      $html .= '<a class="dropdown-item" href="' . e($lien) . '">' . $nomMenu . '</a>';
    }
  }

  return $html;
}

/**
 * Génère le bloc de titre présent au début des pages.
 *
 * @param string $titre Titre de la page.
 * @param string $sous_titre Texte sous le titre.
 * @return string Code HTML du bloc de titre.
 */
function generationEntete(string $titre, string $sous_titre): string
{
  return '<div class="py-5 text-center">
                <img class="d-block mx-auto mb-2" src="images/logo.png" alt="logo photoforyou" width="170" height="115">
                <h1 class="display-5">'.e($titre).'</h1>
                <p class="lead">'.e($sous_titre).'</p>
          </div>';
}
