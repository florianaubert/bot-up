<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<form method="<?= ConfigurationSite::getDebug() ? "get" : "post" ?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="groupe">
    <input type="hidden" name="action" value="creerGroupe">

    <fieldset class="box">
        <legend class="title is-4">Créer un nouveau groupe</legend>

        <div class="field">
            <label class="label" for="nomGroupe_id">Nom du groupe</label>
            <div class="control">
                <input class="input" type="text" placeholder="Mon Super Groupe" name="nomGroupe" id="nomGroupe_id"
                       required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="utilisateurs_id">Ajouter des utilisateurs (logins séparés par des
                virgules)</label>
            <div class="control">
                <textarea class="textarea" placeholder="login1, login2, login3..." name="utilisateurs"
                          id="utilisateurs_id"></textarea>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Créer</button>
            </div>
        </div>
    </fieldset>
</form>