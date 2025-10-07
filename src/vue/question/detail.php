
<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
$titreHTML = htmlspecialchars($question->getTitre());
$planHTML = htmlspecialchars($question->getPlan());
echo "<p>{$titreHTML} ?</p>";
echo "<p>Dont voici le plan :</p>";
echo "<p>{$planHTML}</p>";
require "liste.php";
?>