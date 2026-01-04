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
        <input class="input search-input" type="text" required name="recherche" placeholder="Rechercher une question...">
        <button class="button search-button" type="submit">🔍</button>
    </form>
</div>

<div class="stats-bar">
    <div class="stat-item">
        <span class="stat-number"><?php echo sizeof($questions); ?></span>
        <span class="stat-label"> Questions </span>
    </div>
    <a class="btn-create-primary" href='controleurFrontal.php?controleur=question&action=afficherFormulaireCreation'>
        + Nouvelle Question
    </a>
</div>


<!-- vide -->
<?php if (empty($questions)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">📋</div>
        <h2 class="empty-state-title">Aucune question pour le moment</h2>
        <p class=empty-state-message">Commencez par créer une question</p>
    </div>
<!-- pas vide -->
<?php else: ?>
    <div class="questions-grid">
        <?php for($i = 0; $i < sizeof($questions); $i++) {
            $titreHTML = htmlspecialchars($questions[$i]->getTitre());
            $idQuestionURL = rawurlencode($questions[$i]->getIdQuestion());
            $dateVoteFin = $questions[$i]->getDateVoteFin()->format("Y-m-d");
            $estFini = strtotime($dateVoteFin) <= time();
            ?>
            <?php if (!$questions[$i]->isPrive() || $listePersonnelle): ?>
                <div class='box'>
                    <?php if ($estFini): ?>
                        <span class='button is-success is-light' style='position: absolute; top: 1.5rem; right: 1.5rem; cursor: default;'>FINI</span>
                    <?php endif; ?>

                    <p class='subtitle'><?=$titreHTML;?></p>
                    <p class='content'>Auteur/Autrice : <?=$questions[$i]->getLoginOrganisateur()?></p>

                    <div class='buttons'>
                        <a class='button is-link is-light'
                           href='controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion=<?=$idQuestionURL?>'>
                            Voir Détails
                        </a>

                        <?php if(((!$estAdmin && $estOrga[$i]) || ($estAdmin && !$aLoginInconnu)) && !$estFini): ?>
                            <a class='button is-warning is-light'
                               href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&idQuestion=<?=$idQuestionURL?>'>
                                Modifier
                            </a>
                            <a class='button is-warning is-light'
                               href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionParticipant&idQuestion=<?=$idQuestionURL?>'>
                                Inscrire Participant
                            </a>
                            <a class='button is-danger is-light'
                               href='controleurFrontal.php?controleur=question&action=supprimer&idQuestion=<?=$idQuestionURL?>'>
                                Supprimer
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif;?>
        <?php } ?>
    </div>
<?php endif; ?>

<div class="custom-modal" id="deleteModal">
    <div class="custom-modal-background"></div>
    <div class="custom-modal-card">
        <h2 class="custom-modal-title">Supprimer la question</h2>
        <p class="custom-modal-text">
            Êtes-vous sûr de vouloir supprimer la question
        </p>
        <div class="custom-modal-buttons">
            <button class="btn-secondary" id="deleteModalCancel">Annuler</button>
            <a class="btn-danger" id="deleteModalConfirm" href="#">
                Confirmer
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("deleteModal");
        const confirmBtn = document.getElementById("deleteModalConfirm");
        const closeIcon = document.getElementById("deleteModalClose");
        const cancelBtn = document.getElementById("deleteModalCancel");
        const modalBg = modal.querySelector(".modal-background"); // Bulma modals usually have a background div, but we didn't explicitly add one. Let's rely on the modal-card structure or add the background if needed. Actually, standard Bulma modal has a background. Let's add it to be safe or just target the close buttons.

        // Select all delete buttons
        const deleteButtons = document.querySelectorAll(".btn-delete-question");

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

        // Close modal handlers
        [closeIcon, cancelBtn, modalBg].forEach(el => {
            if (el) el.addEventListener("click", closeModal);
        });

        // Close on background click if it existed, but here we just have the card.
        // If we want standard Bulma behavior we should add <div class="modal-background"></div> inside .modal
    });
</script>
