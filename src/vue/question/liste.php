<?php

use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Lib\ConnexionUtilisateur;

/** @var string $sousTitre */
/** @var Question[] $questions */
/** @var boolean $estAdmin */
/** @var boolean $aLoginInconnu */
/** @var boolean[] $estOrga */
/** @var boolean $listePersonnelle */

?>
<div class="hero-section">
    <h1 class='title'><?php echo !empty($questions)? $sousTitre: "Aucune Question";?></h1>
    <p class="hero-subtitle">Votez pour les questions</p>

    <form class="search-bar" action="controleurFrontal.php" method="<?= ConfigurationSite::getDebug()?"get":"post"?>">
        <input type='hidden' name ='controleur' value="Question">
        <input type='hidden' name='action' value='afficherListe'>
        <input class="input search-input" type="text" required name="recherche"
               placeholder="Rechercher une question...">
        <button class="button search-button" type="submit">🔍</button>
    </form>
</div>

<?php
$titre = "Liste de toutes les questions";
$idGrid = "questions-grid";
$idBtn = "btn-sort-date";
$messageVide = "Aucune question pour le moment";
$peutCreer = true;
$estListeParticipant = false;
require 'elements/listeQuestions.php';
?>

<?php require 'elements/popup.php'; ?>
<?php require 'elements/script.php'; ?>