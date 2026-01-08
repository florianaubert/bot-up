<?php

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;

/** @var Question $question */
/** @var Section[] $sections */
/** @var boolean $estParticipant */
/** @var boolean $estVoteAustralien */
/** @var boolean $aVoteAustralien */

$titreHTML = htmlspecialchars($question->getTitre());
$commentaireQuestionHTML = htmlspecialchars($question->getCommentaire());
$idQuestion = $question->getIdQuestion();
$idQuestionURL = rawurlencode($idQuestion);
?>

<div class="page-header">
    <h1 class="title"><?= $titreHTML ?></h1>
    <?php if (!empty($commentaireQuestionHTML)): ?>
        <p class="subtitle"><?= $commentaireQuestionHTML ?></p>
    <?php endif; ?>
</div>

<div class="detail-layout">
    <div class="detail-content">
        <?php
        foreach ($sections as $index => $section):
            $titreHTML = htmlspecialchars($section->getTitreSection());
            $commentaireHTML = htmlspecialchars($section->getCommentaireSection());
            ?>
            <div class="box section-box">
                <span class="section-number">Section <?= ($index + 1) ?></span>
                <h2 class="section-title"><?= $titreHTML ?></h2>

                <!-- pour afficher ou non le commentaire de la question en fonction de si il est présent -->
                <?php if ($commentaireHTML): ?>
                    <p class='section-comment'><?= $commentaireHTML ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class='box'>
            <p class="subtitle is-5 has-text-weight-bold">Phase de Proposition</p>
            <div class="date-range">
                <div>
                    <span class="date-label">Début</span>
                    <span
                        class="date-value"><?= htmlspecialchars($question->getDatePropositionDebut()->format("d/m/Y")) ?></span>
                </div>
                <div>
                    <span class="date-label">Fin</span>
                    <span
                        class="date-value"><?= htmlspecialchars($question->getDatePropositionFin()->format("d/m/Y")) ?></span>
                </div>
            </div>
        </div>

        <div class='box'>
            <p class="subtitle is-5 has-text-weight-bold">Phase de Vote</p>
            <div class="date-range">
                <div>
                    <span class="date-label">Début</span>
                    <span
                        class="date-value"><?= htmlspecialchars($question->getDateVoteDebut()->format("d/m/Y")) ?></span>
                </div>
                <div>
                    <span class="date-label">Fin</span>
                    <span
                        class="date-value"><?= htmlspecialchars($question->getDateVoteFin()->format("d/m/Y")) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="detail-sidebar">
        <div class="box">
            <h3 class="sidebar-title">Actions</h3>
            <div class="buttons is-flex-direction-column">
                <a class="button is-primary is-fullwidth"
                    href='controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion=<?= $idQuestionURL ?>'>
                    📋 Voir les propositions
                </a>

                <?php
                $now = new DateTime();
                if ($estVoteAustralien) {
                    if ($estParticipant && $question->getDateVoteDebut() <= $now && $question->getDateVoteFin() >= $now) {
                        if (!$aVoteAustralien) {
                            echo "<a class='button is-success is-fullwidth' 
                                href='controleurFrontal.php?controleur=voteAustralien&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
                                ✅ Voter
                                </a>";
                        } else {
                            echo "<a class='button is-warning is-fullwidth' 
                                href='controleurFrontal.php?controleur=voteAustralien&action=afficherFormulaireMiseAJour&idQuestion=$idQuestionURL'>
                                ✏️ Modifier mon vote
                                </a>";
                        }
                    }
                    if ($question->getDateVoteFin() <= $now) {
                        echo "<a class='button is-info is-fullwidth' 
                            href='controleurFrontal.php?controleur=voteAustralien&action=afficherResultat&idQuestion=$idQuestionURL'>
                            📊 Voir les résultats
                            </a>";
                    }
                } else {
                    if ($question->getDateVoteFin() <= $now) {
                        echo "<a class='button is-primary mt-4' 
                            href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherResultat&idQuestion=$idQuestionURL'>
                            📊 Voir les résultats
                            </a>";
                    }
                }
                ?>
            </div>
        </div>

        <div class="box">
            <h3 class="sidebar-title">Informations</h3>
            <div class="content">
                <p class="subtitle has-text-black">Type de vote :<br>
                    <span class="tag is-info"><?= $estVoteAustralien ? "Vote Australien" : "Vote Majoritaire" ?></span>
                </p>

                <?php if (!empty($motsCles)): ?>
                    <p class="subtitle has-text-black">Mots clés :<br>
                        <span class="tags">
                            <?php foreach ($motsCles as $motCle): ?>
                                <span class="tag is-info"><?= htmlspecialchars($motCle->getMot()) ?></span>
                            <?php endforeach; ?>
                        </span>
                    </p>
                <?php endif; ?>

                <?php
                $dateVoteFin = $question->getDateVoteFin();
                $estTermine = $dateVoteFin <= $now;
                ?>
                <p class="subtitle has-text-black">Statut :<br>
                    <?php if ($estTermine): ?>
                        <span class="tag is-success">✓ Terminé</span>
                    <?php elseif ($question->getDateVoteDebut() <= $now): ?>
                        <span class="tag is-warning">🗳️ Vote en cours</span>
                    <?php elseif ($question->getDatePropositionDebut() <= $now): ?>
                        <span class="tag is-primary">📝 Propositions en cours</span>
                    <?php else: ?>
                        <span class="tag is-light">⏳ À venir</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>