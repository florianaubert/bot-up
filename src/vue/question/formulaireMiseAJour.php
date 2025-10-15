<?php
/** @var Question $question */
?>
<form method="get" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="question">
    <input type="hidden" name="action" value="mettreAJour">
    <input type="hidden" name="id" value="<?= htmlspecialchars($question->getId()) ?>">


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
            <label class="label" for="plan_id">Plan</label>
            <div class="control">
                <input class="input" type="text" value="<?= htmlspecialchars($question->getPlan()) ?>" name="plan"
                       id="plan_id" readonly required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="commentaire_id">Commentaire</label>
            <div class="control">
                <input class="input" type="text" value="<?= htmlspecialchars($question->getCommentaire()) ?>"
                       name="commentaire" id="commentaire_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>
