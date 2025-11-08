<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="utilisateur">
    <input type="hidden" name="action" value="connecter">

    <fieldset class="box">
        <legend class="title is-4">Connexion :</legend>

        <div class="field">
            <label class="label" for="login_id">Login</label>
            <div class="control">
                <input class="input" type="text" placeholder="Login" name="login" id="login_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="mdp_id">Mot de passe</label>
            <div class="control">
                <input class="input" type="password" placeholder="Mot de passe" name="mdp" id="mdp_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>