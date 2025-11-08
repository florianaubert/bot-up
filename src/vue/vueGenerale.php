<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../ressources/css/style.css">
    <link rel="stylesheet" href="../ressources/scss/style.scss">
    <title><?php

        use App\Vote\Lib\ConnexionUtilisateur;
        /**
         * @var string $titre
         */
        echo htmlspecialchars($titre); ?></title>
</head>
<body>

<header>
    <nav class="navbar is-primary">
        <div class="navbar-menu is-active">
            <div class="navbar-start">
                <a class="navbar-item" href="controleurFrontal.php?controleur=question">Gestion des Questions</a>
            </div>
            <div class="navbar-end">
                <?php
                if(!ConnexionUtilisateur::estConnecte()) {
                    echo '<a class="navbar-item" href ="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation">
                                <img src="../ressources/img/add-user.png" alt="icône inscription"/>
                            </a>
                            <a class="navbar-item" href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion">
                                <img src="../ressources/img/enter.png" alt="icône connexion"/>
                            </a>';
                }
                else {
                    $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
                    $loginURL = urlencode($loginUtilisateur);
                    echo "<a class='navbar-item' href=\"controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login={$loginURL}\">
                                <img src=\"../ressources/img/user.png\" alt=\"icône détails\" width=\"18\"/>
                            </a>
                        ";
                    echo '<a class="navbar-item" href="controleurFrontal.php?controleur=utilisateur&action=deconnecter">
                                <img src="../ressources/img/logout.png" alt="icône déconnexion" width="18"/>
                            </a>';
                }
                ?>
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
