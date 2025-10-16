<form method="get" action="controleurFrontal.php">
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

        <div class="field">
            <label class="label" for="plan_id">Plan</label>
            <div class="control">
                <input class="input" type="text" placeholder="Plan attendu" name="plan" id="plan_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="commentaire_id">Commentaire</label>
            <div class="control">
                <input class="input" type="text" placeholder="Commentaire (facultatif)" name="commentaire" id="commentaire_id">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>
