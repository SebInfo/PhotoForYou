<?php
$habilitation = $_SESSION['habilitation'] ?? 'V';
$menus = organiserMenus($manager->getMenusParHabilitation($habilitation));
?>
<nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
    <a class="navbar-brand" href="index.php">PhotoForYou</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse"
        data-target="#navbarCollapse" aria-controls="navbarCollapse"
        aria-expanded="false" aria-label="Afficher le menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav mr-auto">
            <?php foreach ($menus as $menu) : ?>
                <?php $sousMenus = $menu['sousMenus']; ?>
                <li class="nav-item<?= $sousMenus !== [] ? ' dropdown' : '' ?>">
                    <?php if ($sousMenus !== []) : ?>
                        <a class="nav-link dropdown-toggle" href="#" id="menu-<?= e((string) $menu['idMenu']) ?>"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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

        <form method="post" class="form-inline mt-md-0">
            <input class="form-control mr-sm-2" type="text" placeholder="Votre recherche" aria-label="Rechercher">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Rechercher</button>

            <?php if (empty($_SESSION['login'])) : ?>
                <ul class="navbar-nav mr-right">
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-dark" href="inscription.php">S'inscrire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-dark" href="connexion.php">S'identifier</a>
                    </li>
                </ul>
            <?php else : ?>
                <ul class="navbar-nav mr-right">
                    <li class="nav-item">
                        <input type="submit" value="Déconnexion" class="btn btn-primary" name="deconnexion">
                    </li>
                </ul>
            <?php endif; ?>
        </form>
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
