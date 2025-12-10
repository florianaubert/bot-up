<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="question">
    <input type="hidden" name="action" value="creerDepuisFormulaire">

    <fieldset class="box">
        <legend class="title is-4">Création d'une question :</legend>

        <div class="field">
            <label class="label" for="titre_id">Titre</label>
            <div class="control">
                <input class="input" type="text" placeholder="Énoncé de la question" name="titre" id="titre_id" required>
            </div>
        </div>


        <div id="sections">
            <div class="field">
                <label class="label" for="section_1">Section</label>
                <div class="control">
                    <textarea class="textarea" placeholder="Section attendu" name="section[]" id="section_1" rows="3" required></textarea>
                </div>
                <label class="label" for="commentaire_1">Commentaire</label>
                <div class="control">
                    <textarea class="textarea" placeholder="Commentaire Section" name="commentaireSection[]" id="commentaire_1" rows="3"></textarea>
                </div>
            </div>

        </div>

        <button type="button" onclick="ajouterSection()" class="button is-primary mt-3">Ajouter section</button>

        <div class="field">
            <label class="label" for="datePropositionDebut_id">Date de début des Propositions</label>
            <div class="control">
                <input type="date" name="datePropositionDebut" id="datePropositionDebut_id" class="input">
            </div>
            <label class="label" for="datePropositionFin_id">Date de fin des Propositions</label>
            <div class="control">
                <input type="date" name="datePropositionFin" id="datePropositionFin_id" class="input">
            </div>
        </div>

        <div class="field">
            <label class="label" for="dateVoteDebut_id">Date de début des Votes</label>
            <div class="control">
                <input type="date" name="dateVoteDebut" id="dateVoteDebut_id" class="input">
            </div>
            <label class="label" for="dateVoteFin_id">Date de fin des Votes</label>
            <div class="control">
                <input type="date" name="dateVoteFin" id="dateVoteFin_id" class="input">
            </div>
        </div>

        <div class="field">
            <label class="label" for="commentaire_id">Commentaire</label>
            <div class="control">
                <input class="input" type="text" placeholder="Commentaire (facultatif)" name="commentaire" id="commentaire_id">
            </div>
        </div>

        <div class="field">
            <label class="label">Type de scrutin</label>
            <div class="control">
                <label class="radio" for="majoritaire_id">
                    <input type="radio" name="typeScrutin" id="majoritaire_id" value="jugement_majoritaire" onclick="toggleMentions(true)" required>
                    Jugement majoritaire
                </label>
                <label class="radio" for="australien_id">
                    <input type="radio" name="typeScrutin" id="australien_id" value="vote_australien" onclick="toggleMentions(false)">
                    Vote australien
                </label>
            </div>
        </div>

        <div class="field" id="mentionsBox" style="display:none;">
            <label class="label" for="mention_id">Mentions utilisées (Dans l'ordre)</label>
            <div id="mentions"></div>
            <button type="button" onclick="ajouterMention()" class="button is-primary" id="mention_id">Ajouter une mention</button>

            <div class="field">
                <label class="label" for="classement_id">
                    Afficher le classement des propositions
                    <input type="checkbox" name="afficherClassement" id="classement_id">
                </label>
            </div>
        </div>


        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>

    </fieldset>
</form>
<script>
    let sectionCount = 1;

    function ajouterSection() {
        sectionCount++;
        let div = document.createElement('div');
        div.className = "field mb-3";
        let sectionId = "section_" + sectionCount;
        let commentaireId = "commentaire_" + sectionCount;
        div.innerHTML =
            `<label class="label" for="${sectionId}">Section ${sectionCount}</label>` +
            '<div class="control">' +
            `<textarea class="textarea" id="${sectionId}" name="section[]" placeholder="Section attendu" rows="3" required></textarea>` +
            '</div>' +
            `<label class="label" for="${commentaireId}">Commentaire ${sectionCount}</label>` +
            '<div class="control">' +
            `<textarea class="textarea" id="${commentaireId}" name="commentaireSection[]" placeholder="Commentaire Section" rows="3"></textarea>` +
            '</div>';
        document.getElementById('sections').appendChild(div);
    }

    let mentionCount = 0;

    function ajouterMention() {
        mentionCount++;
        let mentionDiv = document.createElement('div');
        let mentionId = "mention_" + mentionCount;
        mentionDiv.className = "field";
        mentionDiv.innerHTML =
            `<input class="input" type="text" name="mention[]" id="${mentionId}" placeholder="Nom de la mention (ex : Très bien)" required>`;
        document.getElementById('mentions').appendChild(mentionDiv);
    }

    function toggleMentions(show) {
        document.getElementById('mentionsBox').style.display = show ? 'block' : 'none';
    }
</script>

