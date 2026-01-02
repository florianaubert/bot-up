<?php
use App\Vote\Lib\ConnexionUtilisateur;

if(!ConnexionUtilisateur::estConnecte()) {
    $lienProfil = "controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation";
    $imageProfil = "../ressources/img/add-user.png";
    $altProfil = "icône inscription";
    $lienConnexion = "controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion";
    $imageConnexion = "../ressources/img/enter.png";
    $altConnexion = "icône connexion";
    $loginHTML = "";
    $boutonGestion = null;
}
else {
    $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
    $loginURL = urlencode($loginUtilisateur);
    $loginHTML = htmlspecialchars($loginUtilisateur);
    $boutonGestion = "<a class='navbar-item' href='controleurFrontal.php?controleur=question&action=afficherListeUtilisateur'>Gestion des Questions</a>";
    $lienProfil = "controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login=$loginURL";
    $imageProfil = "../ressources/img/user.png";
    $altProfil = "icône détails";
    $lienConnexion = "controleurFrontal.php?controleur=utilisateur&action=deconnecter";
    $imageConnexion = "../ressources/img/logout.png";
    $altConnexion = "icône déconnexion";
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../ressources/css/style.css">
    <link rel="stylesheet" href="../ressources/scss/style.scss">
    <title><?php

        /**
         * @var string $titre
         */
        echo htmlspecialchars($titre); ?></title>
    <link rel="icon" type="image/png" href="../ressources/img/FFQ1Icone.png">
</head>
<body>

<header>
    <nav class="navbar is-primary">
        <div class="navbar-menu is-active">
            <div class="navbar-start">

                <img src="../ressources/img/FFQ1Icone.png" alt="Logo de la FFQ1" width="65">

                <a class="navbar-item" href="controleurFrontal.php?controleur=question&action=afficherListe">Liste des Questions</a>
                <?= $boutonGestion ?>
                <div class="navbar-item">

                </div>

            </div>
            <div class="navbar-end">
                <?php if (ConnexionUtilisateur::estConnecte()): ?>
                <p class="navbar-item">
                    <?=$loginHTML?>
                </p>
                <?php endif; ?>
                <a class="navbar-item" href ="<?=$lienProfil?>">
                    <img src=<?= $imageProfil ?> alt="<?=$altProfil?>" width="18">
                </a>
                <a class="navbar-item" href="<?=$lienConnexion?>">
                    <img src=<?= $imageConnexion ?> alt="<?=$altConnexion?>" width="18">
                </a>
            </div>
        </div>
    </nav>

    <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
        <div class="breadcrumb-container">
            <nav class="breadcrumb" aria-label="breadcrumbs">
                <ul>
                    <?php foreach ($breadcrumbs as $index => $crumb): ?>
                        <?php if (!empty($crumb['url']) && $index < count($breadcrumbs) - 1): ?>
                            <li><a class="navbar-item" href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['title']) ?></a></li>
                        <?php else: ?>
                            <li class="is-active"><a href="#" aria-current="page"><?= htmlspecialchars($crumb['title']) ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>

    <div>
        <?php
        /** @var string[][] $messagesFlash */
        foreach($messagesFlash as $type => $messagesFlashPourUnType) {
            // $type est l'une des valeurs suivantes : "success", "info", "warning", "danger"
            // $messagesFlashPourUnType est la liste des messages flash d'un type
            foreach ($messagesFlashPourUnType as $messageFlash) {
                echo <<< HTML
            <div class="alert alert-$type">
               $messageFlash
            </div>
            HTML;
            }
        }
        ?>
    </div>
</header>

<main class="section">
    <div class="container">
        <?php
        /**
         * @var string $cheminCorpsVue
         */
        require __DIR__ . "/{$cheminCorpsVue}";
        ?>
    </div>
</main>

<footer class="footer has-background-primary">
    <div class="content has-text-centered">
        <p>Site de Vote de BotUp</p>
    </div>
</footer>

</body>
</html>
