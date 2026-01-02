<?php
/** @var Question $question */
/** @var Section[] $sections */
/** @var Mention[] $mentions */

use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Configuration\ConfigurationSite;

?>

<div class="columns is-centered">
    <div class="column is-8-desktop is-10-tablet">
        <form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
            <input type="hidden" name="controleur" value="question">
            <input type="hidden" name="action" value="mettreAJour">
            <input type="hidden" name="idQuestion" value="<?= htmlspecialchars($question->getIdQuestion()) ?>">

            <fieldset class="box form-container">
                <legend class="title is-4">Mettre à jour une question</legend>

                <div class="section-box mb-5">
                    <span class="section-number">1</span>
                    <h3 class="section-title">Informations Générales</h3>

                    <div class="field">
                        <label class="label" for="titre_id">Titre de la question</label>
                        <div class="control">
                            <input class="input" type="text"
                                   value="<?=htmlspecialchars($question->getTitre())?>" name="titre" id="titre_id"
                                   readonly required>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="commentaire_id">Description / Commentaire</label>
                        <div class="control">
                            <textarea class="textarea"
                                      name="commentaire"
                                      id="commentaire_id"><?= htmlspecialchars($question->getCommentaire()) ?>
                            </textarea>
                        </div>
                    </div>
                    <div class="field">
                        <label class="checkbox">
                            <input type="checkbox" id="prive_display" disabled <?= ($question->isPrive()) ? 'checked' : '' ?>>
                            <span class="has-text-weight-bold">Mettre la question en privé</span>
                        </label>
                    </div>
                </div>

                <div class="section-box mb-5">
                    <span class="section-number">2</span>
                    <h3 class="section-title">Calendrier</h3>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Phase de Propositions</label>
                                <div class="control mb-2">
                                    <label class="label is-small has-text-grey">Début</label>
                                    <input type="date"
                                           value="<?= $question->getDatePropositionDebut()->format('Y-m-d')?>"
                                           name="datePropositionDebut" id="datePropositionDebut_id"
                                           readonly class="input">
                                </div>
                                <div class="control">
                                    <label class="label is-small has-text-grey">Fin</label>
                                    <input type="date"
                                           value="<?= $question->getDatePropositionFin()->format('Y-m-d')?>"
                                           name="datePropositionFin" id="datePropositionFin_id" readonly class="input">
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Phase de Votes</label>
                                <div class="control mb-2">
                                    <label class="label is-small has-text-grey">Début</label>
                                    <input type="date"
                                           value="<?= $question->getDateVoteDebut()->format('Y-m-d')?>"
                                           name="dateVoteDebut" id="dateVoteDebut_id" readonly class="input">
                                </div>
                                <div class="control">
                                    <label class="label is-small has-text-grey">Fin</label>
                                    <input type="date"
                                           value="<?= $question->getDateVoteFin()->format('Y-m-d')?>"
                                           name="dateVoteFin" id="dateVoteFin_id" readonly class="input">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-box mb-5">
                    <span class="section-number">3</span>
                    <h3 class="section-title">Sections</h3>

                    <div id="sections-container">
                        <div class="box has-background-light mb-4" id="section-box-1">
                            <?php
                            foreach ($sections as $index => $section):
                            $titreHTML =  htmlspecialchars($section->getTitreSection());
                            $commentaireHTML =  htmlspecialchars($section->getCommentaireSection());
                            ?>
                                <div class="field">
                                    <label class="label" for="titreSection_id_<?=$index+1?>">Section <?=$index+1?></label>
                                    <input type="hidden" name="sectionId[]" value="<?= htmlspecialchars($section->getIdSection())?>">
                                <div class="control">
                                    <input class='input' type='text' name='titreSection[]'
                                           value="<?=$titreHTML?>"
                                           id='titreSection_id_<?=$index+1?>' readonly required>
                                </div>
                            </div>
                            <div class="field">
                                <label class="label" for="commentaireSection_id_<?=$index+1?>">Description</label>
                                <div class="control">
                                    <input class='input' type='text' name='commentaireSection[]'
                                           value="<?=$commentaireHTML?>"
                                           id='commentaireSection_id_<?=$index+1?>'>
                                </div>
                            </div>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>

                <div class="section-box mb-5">
                    <span class="section-number">4</span>
                    <h3 class="section-title">Type de Scrutin</h3>

                    <div class="field">
                        <label class="label">Type sélectionné</label>
                        <div class="control">
                            <input type="text" class="input"
                                   value="<?= htmlspecialchars($question->getTypeScrutin()) ?>" readonly required>
                        </div>
                    </div>

                    <?php if ($question->getTypeScrutin() === 'jugement_majoritaire'): ?>
                        <div class="field mt-4">
                            <label class="label">Mentions utilisées</label>
                            <div class="tags are-medium">
                                <?php foreach ($mentions as $mention): ?>
                                    <span class="tag is-info is-light"><?= htmlspecialchars($mention)?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="field mt-4">
                            <label class="checkbox">
                                <input type="checkbox" disabled <?= $question->getAfficherClassement() ? 'checked' : '' ?>>
                                <span class="has-text-weight-bold">Afficher le classement des propositions</span>
                            </label>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="button is-primary is-medium">
                        <span>Mettre à jour</span>
                        <span class="icon is-small"><i class="fas fa-save"></i></span>
                    </button>
                </div>
            </fieldset>
        </form>
    </div>
</div>