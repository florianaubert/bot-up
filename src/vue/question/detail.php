<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Détail d'une Question</title>
</head>
<body>
<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
$titreHTML = htmlspecialchars($question->getTitre());
$planHTML = htmlspecialchars($question->getPlan());

echo "<p>{$titreHTML} ? Dont voici le plan :</p>";
echo "<p>{$planHTML}</p>";
?>
</body>
</html>