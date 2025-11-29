<?php
use App\Vote\Lib\ConnexionUtilisateur;

$lien1 = "";
$nom1 = "";
if(!ConnexionUtilisateur::estConnecte()) {
    $lien2 = "controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation";
    $img2 = "../ressources/img/add-user.png";
    $alt2 = "icône inscription";
    $lien3 = "controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion";
    $img3 = "../ressources/img/enter.png";
    $alt3 = "icône connexion";
    $loginHTML = "";
}
else {
    $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
    $loginURL = urlencode($loginUtilisateur);
    $loginHTML = htmlspecialchars($loginUtilisateur);
    $lien1 = "controleurFrontal.php?controleur=question&action=afficherListeUtilisateur";
    $nom1 = "Gestion des Questions";
    $lien2 = "controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login=$loginURL";
    $img2 = "../ressources/img/user.png";
    $alt2 = "icône détails";
    $lien3 = "controleurFrontal.php?controleur=utilisateur&action=deconnecter";
    $img3 = "../ressources/img/logout.png";
    $alt3 = "icône déconnexion";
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
    <link rel="icon" type="image/png" href="../ressources/img/FFQ1Icone.png"/>
</head>
<body>

<header>
    <nav class="navbar is-primary">
        <div class="navbar-menu is-active">
            <div class="navbar-start">

                    <img src="../ressources/img/FFQ1Icone.png" alt="Logo de la FFQ1" width="100" height="100"/>

                <a class="navbar-item" href="controleurFrontal.php?controleur=question&action=afficherListe">Liste des Questions</a>
                <a class="navbar-item" href=<?= $lien1 ?>><?= $nom1 ?></a>

                <div class="navbar-item">
                <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
                    <nav class="breadcrumb" aria-label="breadcrumbs">
                        <ul>
                            <?php foreach ($breadcrumbs as $index => $crumb): ?>
                                <?php if (!empty($crumb['url']) && $index < count($breadcrumbs) - 1): ?>
                                    <li><a class="navbar-item" href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['title']) ?></a></li>
                                <?php else: ?>
                                    <li class="is-active"><a class="navbar-item" href="#" aria-current="page"><?= htmlspecialchars($crumb['title']) ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
                </div>

            </div>
            <div class="navbar-end">
                <p class="navbar-item">
                    <?=$loginHTML?>
                </p>
                <a class="navbar-item" href =<?= $lien2 ?>>
                    <img src=<?= $img2 ?> alt=<?= $alt2 ?> width="18"/>
                </a>
                <a class="navbar-item" href=<?= $lien3 ?>>
                    <img src=<?= $img3 ?> alt=<?= $alt3 ?> width="18"/>
                </a>
            </div>
        </div>
    </nav>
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
