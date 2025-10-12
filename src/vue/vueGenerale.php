<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../ressources/css/style.css">
    <title><?php
        /**
         * @var string $titre
         */
        echo $titre; ?></title>
</head>
<body>
<header>
    <nav>
        <ul>
            <li>
                <a href="controleurFrontal.php?controleur=question">Gestion des Questions</a>
            </li><li>
                <a href="controleurFrontal.php?controleur=proposition">Gestion des Propositions</a>
            </li>
        </ul>
    </nav>
</header>
<main>
    <?php
    /**
     * @var string $cheminCorpsVue
     */
    require __DIR__ . "/{$cheminCorpsVue}";
    ?>
</main>
<footer>
    <p>
        Site de Vote de BotUp
    </p>
</footer>
</body>
</html>