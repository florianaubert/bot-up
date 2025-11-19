<?php
/** @var string $titre */
use App\Vote\Modele\DataObject\Question;
use \App\Vote\Lib\ConnexionUtilisateur;
use \App\Vote\Modele\Repository\UtilisateurRepository;

echo "<h1 class='title'>{$titre}</h1>";

/** @var Question[] $questions */
foreach ($questions as $question) {
    $titreHTML = htmlspecialchars($question->getTitre());
    $clePrimaireURL = rawurlencode($question->getId());

    echo "<div class='box'>";
    echo "<p class='subtitle'>{$titreHTML}</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=question&action=afficherDetail&id={$clePrimaireURL}'>Voir Détails</a>";
    if((!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::estOrganisateur($question->getId())) ||
        (ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) != null)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=question&action=supprimer&id={$clePrimaireURL}'>Supprimer</a>";
        echo "<a class='button is-warning is-light' href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&id={$clePrimaireURL}'>Modifier</a>";
        echo "<a class='button is-warning is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionParticipant&idQuestion={$clePrimaireURL}'>Inscrire Participant</a>";
    }
    if (strtotime($question->getDateVoteFin()->format("Y-m-d")) <= time()) {
        echo "<span class='button is-success is-light ml-6'>FINI</span>";
    }
    echo "</div>";
    echo "</div>";
}

// Bouton pour créer une nouvelle question
echo "<a class='button is-primary mt-4' href='controleurFrontal.php?controleur=question&action=afficherFormulaireCreation'>Créer une Question</a>";
?>
