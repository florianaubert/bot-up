<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<div class="columns is-centered">
    <div class="column is-8-desktop is-10-tablet">
        <form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
            <input type="hidden" name="controleur" value="question">
            <input type="hidden" name="action" value="creerDepuisFormulaire">

            <fieldset class="box form-container">
                <legend class="title is-4">Créer une nouvelle question</legend>

                <div class="section-box mb-5">
                    <span class="section-number">1</span>
                    <h3 class="section-title">Informations Générales</h3>

                    <div class="field">
                        <label class="label" for="titre_id">Titre de la question</label>
                        <div class="control has-icons-left">
                            <input class="input is-medium" type="text" placeholder="Ex: Quel plat préférez-vous ?"
                                   name="titre" id="titre_id" required>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="commentaire_id">Description / Commentaire</label>
                        <div class="control">
                            <textarea class="textarea" placeholder="Détails supplémentaires pour les participants"
                                      name="commentaire" id="commentaire_id" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="field">
                    <label class="checkbox">
                            <input type="checkbox" name="prive" id="prive">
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
                                    <input type="date" name="datePropositionDebut" id="datePropositionDebut_id"
                                           class="input">
                                </div>
                                <div class="control">
                                    <label class="label is-small has-text-grey">Fin</label>
                                    <input type="date" name="datePropositionFin" id="datePropositionFin_id"
                                           class="input">
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Phase de Votes</label>
                                <div class="control mb-2">
                                    <label class="label is-small has-text-grey">Début</label>
                                    <input type="date" name="dateVoteDebut" id="dateVoteDebut_id" class="input">
                                </div>
                                <div class="control">
                                    <label class="label is-small has-text-grey">Fin</label>
                                    <input type="date" name="dateVoteFin" id="dateVoteFin_id" class="input">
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
                            <div class="field">
                                <label class="label" for="section_1">Section 1</label>
                                <div class="control">
                                    <input class="input" type="text" placeholder="Titre de la section" name="section[]"
                                           id="section_1" required>
                                </div>
                            </div>
                            <div class="field">
                                <label class="label" for="commentaire_1">Description</label>
                                <div class="control">
                                    <textarea class="textarea" placeholder="Description de la section"
                                              name="commentaireSection[]" id="commentaire_1" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" onclick="ajouterSection()" class="button is-info is-light is-fullwidth">
                        <span>+ Ajouter une section</span>
                    </button>
                </div>

                <div class="section-box mb-5">
                    <span class="section-number">4</span>
                    <h3 class="section-title">Type de scrutin</h3>

                    <div class="columns">
                        <div class="column">
                            <div class="control">
                                <label class="radio box has-text-centered p-4" style="height: 100%; cursor: pointer;">
                                    <input type="radio" name="typeScrutin" value="jugement_majoritaire"
                                           onclick="toggleMentions(true)" required>
                                    <span class="is-block has-text-weight-bold is-size-5 mt-2">Jugement
                                        majoritaire</span>
                                </label>
                            </div>
                        </div>
                        <div class="column">
                            <div class="control">
                                <label class="radio box has-text-centered p-4" style="height: 100%; cursor: pointer;">
                                    <input type="radio" name="typeScrutin" value="vote_australien"
                                           onclick="toggleMentions(false)">
                                    <span class="is-block has-text-weight-bold is-size-5 mt-2">Vote Australien</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="box has-background-white-ter mt-4" id="mentionsBox" style="display:none;">
                        <h4 class="title is-6">Configuration des mentions</h4>

                        <div id="mentions_container"></div>

                        <button type="button" onclick="ajouterMention()"
                                class="button is-small is-info is-outlined mt-3">
                            + Ajouter une mention
                        </button>

                        <div class="field mt-4 pt-4" style="border-top: 1px solid #dbdbdb;">
                            <label class="checkbox">
                                <input type="checkbox" name="afficherClassement" id="classement_id">
                                <span class="has-text-weight-bold">Afficher le classement des propositions</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="section-box mb-5">
                    <span class="section-number">5</span>
                    <h3 class="section-title">Choix des mots-clés</h3>
                    <div class="box has-background-white-ter mt-4" id="motsClesBox" style="display:block;">
                        <h4 class="title is-6">Configuration des mots-clés</h4>

                        <div id="motsCles_container"></div>

                        <button type="button" onclick="ajouterMotCle()"
                                class="button is-small is-info is-outlined mt-3">
                            + Ajouter un mot-clé
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="button is-primary">
                        <span>Créer la question</span>
                    </button>
                </div>

            </fieldset>
        </form>
    </div>
</div>

<script>
    let sectionCount = 1;

    function ajouterSection() {
        sectionCount++;
        let container = document.getElementById('sections-container');
        let div = document.createElement('div');
        div.className = "box has-background-light mb-4";
        div.id = "section-box-" + sectionCount;

        let sectionId = "section_" + sectionCount;
        let commentaireId = "commentaire_" + sectionCount;

        div.innerHTML = `
            <div class="level is-mobile mb-2">
                <div class="level-left">
                    <label class="label is-small" for="${sectionId}">Section ${sectionCount}</label>
                </div>
                <div class="level-right">
                    <button type="button" class="delete" onclick="this.closest('.box').remove()"></button>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <input class="input" type="text" id="${sectionId}" name="section[]" placeholder="Titre de la section" required>
                </div>
            </div>
            <div class="field">
                <label class="label is-small" for="${commentaireId}">Description</label>
                <div class="control">
                    <textarea class="textarea" id="${commentaireId}" name="commentaireSection[]" placeholder="Description de la section" rows="2"></textarea>
                </div>
            </div>
        `;
        container.appendChild(div)
    }
    let mentionCount = 0;

    function ajouterMention() {
        mentionCount++;
        let container = document.getElementById('mentions_container');
        let div = document.createElement('div');
        div.className = "field has-addons mb-2";
        let mentionId = "mention_" + mentionCount;

        div.innerHTML = `
            <div class="control is-expanded">
                <input class="input is-small" style="height: 100%" type="text" name="mention[]" id="${mentionId}" placeholder="Nom de la mention (ex : Très bien)" required>
            </div>
            <div class="control">
                <button type="button" class="button is-small is-danger is-outlined" onclick="this.closest('.field').remove()">
                    <span class="icon is-small">X</span>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    let motCleCount = 0;
    function ajouterMotCle() {
        motCleCount++;
        let container = document.getElementById('motsCles_container');
        let div = document.createElement('div');
        div.className = "field has-addons mb-2";
        let motCleId = "motCle_" + motCleCount;

        div.innerHTML = `
            <div class="control is-expanded">
                <input class="input is-small" style="height: 100%" type="text" name="motCle[]" id="${motCleId}" placeholder="Nom du mot-clé">
            </div>
            <div class="control">
                <button type="button" class="button is-small is-danger is-outlined" onclick="this.closest('.field').remove()">
                    <span class="icon is-small">X</span>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    function toggleMentions(show) {
        let box = document.getElementById('mentionsBox');
        if (show) {
            box.style.display = 'block';
            box.style.opacity = 0;
            setTimeout(() => {
                box.style.transition = 'opacity 0.3s ease';
                box.style.opacity = 1;
            }, 10);
        } else {
            box.style.display = 'none';
        }
    }
</script>

