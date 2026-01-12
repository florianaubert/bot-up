<?php
/** @var string $sousTitre */
/** @var string $idQuestion */
/** @var Question $question */
/** @var Proposition[] $propositions */
/** @var Utilisateur $utilisateurConnecte */
/** @var boolean[] $peutVoterParProposition */
/** @var boolean[] $peutModifierVoteParProposition */


use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Utilisateur;

$sousTitreHTML = htmlspecialchars($sousTitre);
echo "<h1 class='title'>$sousTitreHTML</h1>";

$now = new DateTime();
$idQuestion = $question->getIdQuestion();

foreach ($propositions as $proposition) {
    $idProposition = $proposition->getIdProposition();
    $idPropositionURL = rawurlencode($idProposition);
    $titrePropositionHTML=htmlspecialchars($proposition->getTitreProposition());

    echo "<div class='box'>";
    echo "<p class='subtitle'>Proposition : $titrePropositionHTML</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-small is-info is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$idPropositionURL}'>Voir Détails</a>";
    if (
        (!ConnexionUtilisateur::estAdministrateur() && (ConnexionUtilisateur::estAuteur($idProposition) || ConnexionUtilisateur::estCoAuteur($idProposition))) ||
        (ConnexionUtilisateur::estAdministrateur() && $utilisateurConnecte != null)
    ) {
        echo "<a class='button is-small is-danger is-light open-delete-proposition-modal' data-href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$idPropositionURL}' href='#'>Supprimer</a>";
        echo "<a class='button is-small is-warning is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier</a>";
        echo "<a class='button is-small is-warning is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionCoAuteur&idProposition={$idPropositionURL}'>Inscrire Co-Auteur</a>";
    }
    if (ConnexionUtilisateur::estConnecte() && $question->getDateVoteDebut() <= $now && $question->getDateVoteFin() >= $now) {
        if($peutVoterParProposition[$idProposition]) {
            echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&idProposition={$idPropositionURL}'>Voter</a>";
        } else if ($peutModifierVoteParProposition[$idProposition]) {
            echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier Vote</a>";
        }
    }
    echo "</div>";
    echo "</div>";
}

$idQuestionURL = rawurlencode($idQuestion);
$now = new DateTime();
// Bouton pour créer une nouvelle proposition
if(ConnexionUtilisateur::estParticipant($idQuestion) && $question->getDatePropositionDebut() <= $now && $question->getDatePropositionFin() >= $now) {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
    Créer une Proposition</a>";
}
?>

<div class="custom-modal" id="deletePropositionModal">
    <div class="custom-modal-backdrop"></div>
    <div class="custom-modal-card">
        <h2 class="custom-modal-title">Supprimer la proposition</h2>
        <p class="custom-modal-text">
            Êtes-vous sûr de vouloir supprimer cette proposition&nbsp;?
        </p>
        <div class="custom-modal-buttons">
            <button class="btn-secondary" id="deletePropositionModalCancel">Annuler</button>
            <a class="btn-danger" id="deletePropositionModalConfirm" href="#">
                Confirmer
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("deletePropositionModal");
        const confirmBtn = document.getElementById("deletePropositionModalConfirm");
        const cancelBtn = document.getElementById("deletePropositionModalCancel");
        const backdrop = document.querySelector("#deletePropositionModal .custom-modal-backdrop");
        const deleteButtons = document.querySelectorAll(".open-delete-proposition-modal");

        function openModal(url) {
            confirmBtn.setAttribute("href", url);
            modal.classList.add("is-active");
        }

        function closeModal() {
            modal.classList.remove("is-active");
        }

        deleteButtons.forEach(btn => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                const url = this.getAttribute("data-href");
                openModal(url);
            });
        });

        if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
        if (backdrop) backdrop.addEventListener("click", closeModal);
    });
</script>