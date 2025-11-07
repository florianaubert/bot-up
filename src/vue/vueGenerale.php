<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../ressources/css/style.css">
    <link rel="stylesheet" href="../ressources/scss/style.scss">
    <title><?php
        /**
         * @var string $titre
         */
        echo $titre; ?></title>
</head>
<body>

<header class="navbar is-primary">
    <nav class="navbar-menu">
        <ul class="navbar-start">
            <li class="navbar-item">
                <a href="controleurFrontal.php?controleur=question">Gestion des Questions</a>
            </li>
            <!--<li class="navbar-item">
                <a href="controleurFrontal.php?controleur=proposition">Gestion des Propositions</a>
            </li>-->
        </ul>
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
