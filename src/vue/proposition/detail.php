
<?php
/** @var \App\Vote\Modele\DataObject\Proposition $proposition */
$idHTML = htmlspecialchars($proposition->getId());
echo "<p>Voici l'id de la proposition : {$idHTML}</p>";
require "liste.php";
?>