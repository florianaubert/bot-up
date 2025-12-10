<?php
/** @var Question $question */
/** @var Section[] $sections */
/** @var Mention[] $mentions */

use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\Repository\MentionRepository;

?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="question">
    <input type="hidden" name="action" value="mettreAJour">
    <input type="hidden" name="idQuestion" value="<?= htmlspecialchars($question->getIdQuestion()) ?>">


    <fieldset class="box">
        <legend class="title is-4">Mise à jour d'un commentaire</legend>

        <div class="field">
            <label class="label" for="titre_id">Titre</label>
            <div class="control">
                <input class="input" type="text" value="<?= htmlspecialchars($question->getTitre()) ?>" name="titre"
                       id="titre_id" readonly required>
            </div>
        </div>

        <div class="field">
            <?php
            foreach ($sections as $index => $section) {
                echo '<input type="hidden" name="sectionId[]" value="' . htmlspecialchars($section->getIdSection()) . '">';
                $titreHTML =  htmlspecialchars($section->getTitreSection());
                echo "<label for='titreSection_id_{$index}' class='subtitle is-5 has-text-weight-bold'>Section : $titreHTML </label>";
                echo "<input class='input' type='text' name='titreSection[]' id='titreSection_id_{$index}' readonly required>";
                $commentaireHTML =  htmlspecialchars($section->getCommentaireSection());
                echo "<label for='commentaireSection_id_{$index}' class='subtitle is-5 has-text-weight-bold'>Commentaire : {$commentaireHTML} </label>";
                echo "<input class='input' type='text' name='commentaireSection[]' id='commentaireSection_id_{$index}'>";
            }
            ?>
        </div>

        <div class="field">
            <label class="subtitle is-5 has-text-weight-bold" for="datePropositionDebut_id">Date de début des Propositions</label>
            <div class="control">
                <input type="date" value="<?= $question->getDatePropositionDebut()->format('Y-m-d')?>"
                       name="datePropositionDebut" id="datePropositionDebut_id" readonly class="input">
            </div>
            <label class="subtitle is-5 has-text-weight-bold" for="datePropositionFin_id">Date de fin des Propositions</label>
            <div class="control">
                <input type="date" value="<?= $question->getDatePropositionFin()->format('Y-m-d')?>"
                       name="datePropositionFin" id="datePropositionFin_id" readonly class="input">
            </div>
        </div>

        <div class="field">
            <label class="subtitle is-5 has-text-weight-bold" for="dateVoteDebut_id">Date de début des Votes</label>
            <div class="control">
                <input type="date" value="<?= $question->getDateVoteDebut()->format('Y-m-d')?>" name="dateVoteDebut"
                       id="dateVoteDebut_id" readonly class="input">
            </div>
            <label class="subtitle is-5 has-text-weight-bold" for="dateVoteFin_id">Date de fin des Votes</label>
            <div class="control">
                <input type="date" value="<?= $question->getDateVoteFin()->format('Y-m-d')?>" name="dateVoteFin"
                       id="dateVoteFin_id" readonly class="input">
            </div>
        </div>

        <div class="field">
            <label class="subtitle is-5 has-text-weight-bold" for="commentaire_id">Commentaire</label>
            <div class="control">
                <input class="input" type="text" value="<?= htmlspecialchars($question->getCommentaire()) ?>"
                       name="commentaire" id="commentaire_id">
            </div>
        </div>

        <div class="field">
            <label class="subtitle is-5 has-text-weight-bold">Type de scrutin</label>
            <div class="control">
                <input type="text" class="input" value="<?= htmlspecialchars($question->getTypeScrutin()) ?>" readonly required>
            </div>
        </div>

        <?php if ($question->getTypeScrutin() === 'jugement_majoritaire'): ?>
            <div class="field">
                <label class="subtitle is-5 has-text-weight-bold">Mentions utilisées</label>
                <div>
                    <?php foreach ($mentions as $mention): ?>
                        <input class="input mb-2" type="text" value="<?= htmlspecialchars($mention) ?>" readonly>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="field">
                <label class="subtitle is-5 has-text-weight-bold">
                    Afficher le classement des propositions
                    <input type="checkbox" disabled <?= $question->getAfficherClassement() ? 'checked' : '' ?>>
                </label>
            </div>
        <?php endif; ?>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>
