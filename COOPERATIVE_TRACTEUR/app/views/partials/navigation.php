
<?php
$currentPage = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<header class="site-header">
    <div class="site-header-container">

        <a href="/interventions" class="site-brand">
            Coopérative Tracteurs
            <span>Gestion agricole</span>
        </a>

        <nav class="site-navigation">
            <a href="/interventions"
               class="<?= $currentPage == '/interventions' || $currentPage == '/' ? 'active' : '' ?>">
                Interventions
            </a>

            <a href="/liste-interventions"
               class="<?= $currentPage == '/liste-interventions' ? 'active' : '' ?>">
                Historique
            </a>

            <a href="/journalier"
               class="<?= $currentPage == '/journalier' ? 'active' : '' ?>">
                Activités
            </a>

            <a href="/salaires"
               class="<?= $currentPage == '/salaires' ? 'active' : '' ?>">
                Salaires
            </a>

            <a href="/parametres"
               class="<?= $currentPage == '/parametres' ? 'active' : '' ?>">
                Paramètres
            </a>

            <a href="/disponibilite"
               class="<?= $currentPage == '/disponibilite' ? 'active' : '' ?>">
                Disponibilité
            </a>

            <a href="/benefices"
               class="<?= $currentPage == '/benefices' ? 'active' : '' ?>">
                Bénéfices
            </a>

            <a href="/bilan-mensuel"
               class="<?= $currentPage == '/bilan-mensuel' ? 'active' : '' ?>">
                Bilan mensuel
            </a>
        </nav>

    </div>
</header>