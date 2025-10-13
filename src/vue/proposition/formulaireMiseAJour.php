<form method="get" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="proposition">
    <input type='hidden' name='action' value='mettreAJour'>
    <input type='hidden' name='id' value='<?= htmlspecialchars($proposition->getId()) ?>'>

    <fieldset class="box">
        <legend class="title is-4">Mise à jour de la proposition</legend>

        <div class="field">
            <label class="label" for="idQuestion_id">idQuestion</label>
            <div class="control">
                <input class="input" type="text" value=<?= htmlspecialchars($proposition->getIdQuestion()) ?>
                name="idQuestion" id="idQuestion_id" required readonly>
            </div>
        </div>

        <div class="field">
            <label class="label" for="description_id">Description</label>
            <div class="control">
                <input class="InputAddOn-field" type="text" value=<?= htmlspecialchars($proposition->getDescription()) ?>
                name="description" id="description_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>