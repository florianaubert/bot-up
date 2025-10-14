<form method="get" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="proposition">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name='idQuestion' value='<?php /**@var string $idQuestion*/ echo $idQuestion ?>'>

    <fieldset class="box">
        <legend class="title is-4">Création d'une proposition pour la question
            <?php echo $idQuestion ?> :</legend>

        <div class="field">
            <label class="label" for="description_id">Description</label>
            <div class="control">
                <input class="input" type="text" placeholder="Description" name="description" id="description_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>