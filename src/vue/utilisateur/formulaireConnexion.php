<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<div class="columns is-centered is-vcentered" style="min-height: 60vh;">
    <div class="column is-5-desktop is-6-tablet">
        <form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
            <input type="hidden" name="controleur" value="utilisateur">
            <input type="hidden" name="action" value="connecter">

            <fieldset class="box">
                <legend class="title is-4">Connexion</legend>
                <div class="has-text-centered mb-5">
                </div>

                <div class="field">
                    <label class="label" for="login_id">Identifiant</label>
                    <div class="control">
                        <input class="input" type="text" placeholder="Votre identifiant" name="login" id="login_id" required>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="mdp_id">Mot de passe</label>
                    <div class="control">
                        <input class="input" type="password" placeholder="Votre mot de passe" name="mdp" id="mdp_id" required>
                    </div>
                </div>

                <div class="field mt-5">
                    <div class="control">
                        <button type="submit" class="button is-primary is-fullwidth is-medium">
                            <span>Se connecter</span>
                        </button>
                    </div>
                </div>

                <div class="has-text-centered mt-4">
                    <a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation"
                       class="is-size-7 has-text-link">Pas encore de compte ? S'inscrire</a>
                </div>
            </fieldset>
        </form>
    </div>
</div>