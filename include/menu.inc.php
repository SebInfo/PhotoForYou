<?php
$habilitation = $_SESSION['habilitation'] ?? 'V';
$menus = organiserMenus($manager->getMenusParHabilitation($habilitation));
$utilisateurConnecte = null;

if (!empty($_SESSION['login']) && isset($_SESSION['idUtilisateur']))
{
    $utilisateurConnecte = $manager->getUtilisateurParId((int) $_SESSION['idUtilisateur']);
}
?>
<nav class="navbar navbar-expand-md navbar-dark sticky-top bg-dark">
    <a class="navbar-brand" href="index.php">PhotoForYou</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse" aria-controls="navbarCollapse"
        aria-expanded="false" aria-label="Afficher le menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav me-auto">
            <?php foreach ($menus as $menu) : ?>
                <?php $sousMenus = $menu['sousMenus']; ?>
                <li class="nav-item<?= $sousMenus !== [] ? ' dropdown' : '' ?>">
                    <?php if ($sousMenus !== []) : ?>
                        <a class="nav-link dropdown-toggle" href="#" id="menu-<?= e((string) $menu['idMenu']) ?>"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e($menu['nomMenu']) ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="menu-<?= e((string) $menu['idMenu']) ?>">
                            <?= afficherSousMenus($sousMenus) ?>
                        </div>
                    <?php elseif (trim((string) $menu['Lien']) === '') : ?>
                        <span class="nav-link disabled"><?= e($menu['nomMenu']) ?></span>
                    <?php else : ?>
                        <a class="nav-link" href="<?= e($menu['Lien']) ?>"><?= e($menu['nomMenu']) ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-md-0">
            <form method="get" class="w-100" role="search">
                <div class="input-group">
                    <input class="form-control" type="search" name="recherche" placeholder="Votre recherche" aria-label="Rechercher">
                    <button class="btn btn-outline-light" type="submit">Rechercher</button>
                </div>
            </form>

            <?php if (empty($_SESSION['login'])) : ?>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a class="btn btn-outline-light" href="inscription.php">S'inscrire</a>
                    <a class="btn btn-primary" href="connexion.php">S'identifier</a>
                </div>
            <?php else : ?>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($utilisateurConnecte !== false && $utilisateurConnecte !== null && $utilisateurConnecte->getPhoto() !== null) : ?>
                        <a href="profil.php" class="d-inline-flex align-items-center" aria-label="Ouvrir mon profil">
                            <img src="<?= e($utilisateurConnecte->getPhoto()) ?>" alt="Ma photo de profil" class="rounded-circle object-fit-cover border border-2 border-light" width="40" height="40">
                        </a>
                    <?php elseif ($utilisateurConnecte !== false && $utilisateurConnecte !== null) : ?>
                        <a href="profil.php" class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center text-decoration-none" style="width: 40px; height: 40px;" aria-label="Ouvrir mon profil">
                            <?= e(mb_strtoupper(mb_substr($utilisateurConnecte->getPrenom(), 0, 1))) ?>
                        </a>
                    <?php endif; ?>
                    <form method="post" class="d-grid">
                        <button type="submit" class="btn btn-outline-light text-nowrap" name="deconnexion" value="1">Déconnexion</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
<script>
document.querySelectorAll('.dropdown-submenu > .dropdown-toggle').forEach(function (bouton) {
    bouton.addEventListener('click', function (evenement) {
        evenement.preventDefault();
        evenement.stopPropagation();

        var sousMenu = bouton.nextElementSibling;
        var menusOuverts = bouton.closest('.dropdown-menu').querySelectorAll('.dropdown-menu.show');

        menusOuverts.forEach(function (menuOuvert) {
            if (menuOuvert !== sousMenu) {
                menuOuvert.classList.remove('show');
            }
        });

        sousMenu.classList.toggle('show');
    });
});
</script>
