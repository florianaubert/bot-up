<?php
use App\Vote\Modele\DataObject\Question;
use App\Vote\Lib\ConnexionUtilisateur;

/** @var string $sousTitre */
/** @var Question[] $questions */
/** @var boolean $estAdmin */
/** @var boolean $aLoginInconnu */
/** @var boolean[] $estOrga */

?>

<form class="search-bar" action="controleurFrontal.php" method="get">
    <input type='hidden' name ='controleur' value="Question">
    <input type='hidden' name='action' value='afficherListeParMotsCles'>
    <input class="input search-input" type="text" name="recherche" placeholder="Rechercher...">
    <button class="button search-button" type="submit">
        🔍
    </button>
</form>

<h1 class='title'><?php echo !empty($questions)? $sousTitre: "Aucune Questions";?></h1>

<?php for($i = 0; $i < sizeof($questions); $i++) {
    $titreHTML = htmlspecialchars($questions[$i]->getTitre());
    $idQuestionURL = rawurlencode($questions[$i]->getIdQuestion());

    echo "<div class='box'>";
    echo "<p class='subtitle'>{$titreHTML}</p>";
    echo "<p class='content'>Auteur/Autrice : {$questions[$i]->getLoginOrganisateur()}</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}'>Voir Détails</a>";
    if((!$estAdmin && $estOrga[$i]) ||
        ($estAdmin && !$aLoginInconnu)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=question&action=supprimer&idQuestion={$idQuestionURL}'>Supprimer</a>";
        echo "<a class='button is-warning is-light' href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&idQuestion={$idQuestionURL}'>Modifier</a>";
        echo "<a class='button is-warning is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionParticipant&idQuestion={$idQuestionURL}'>Inscrire Participant</a>";
    }
    if (strtotime($questions[$i]->getDateVoteFin()->format("Y-m-d")) <= time()) {
        echo "<span class='button is-success is-light ml-6'>FINI</span>";
    }
    echo "</div>";
    echo "</div>";
}
?>
<a class='button is-primary mt-4' href='controleurFrontal.php?controleur=question&action=afficherFormulaireCreation'>Créer une question</a>

