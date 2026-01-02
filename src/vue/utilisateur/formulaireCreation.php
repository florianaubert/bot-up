<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Lib\ConnexionUtilisateur;

?>
<div class="columns is-centered is-vcentered" style="min-height: 80vh">
    <div class="column is-5-desktop is-6-tablet">
        <form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
            <input type="hidden" name="controleur" value="utilisateur">
            <input type="hidden" name="action" value="creerDepuisFormulaire">

            <fieldset class="box">
                <legend class="title is-4 has-text-centered mb-4">Inscription</legend>

                <div class="field">
                    <label class="label" for="login_id">Identifiant</label>
                    <div class="control">
                        <input class="input" type="text" placeholder="Choisissez un identifiant" name="login"
                               id="login_id" required>
                    </div>
                </div>

                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label" for="nom_id">Nom</label>
                            <div class="control">
                                <input class="input" type="text" placeholder="Votre nom" name="nom" id="nom_id"
                                       required>
                            </div>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label" for="prenom_id">Prénom</label>
                            <div class="control">
                                <input class="input" type="text" placeholder="Votre prénom" name="prenom"
                                       id="prenom_id" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="dateNaissance_id">Date de Naissance</label>
                    <div class="control">
                        <input type="date" name="dateNaissance" id="dateNaissance_id" class="input">
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="email_id">Email</label>
                    <div class="control">
                        <input class="input" type="email" placeholder="votre.email@exemple.com" name="email"
                               id="email_id" required>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="mdp_id">Mot de passe</label>
                    <div class="control">
                        <input class="input" type="password" placeholder="Choisissez un mot de passe"
                               name="mdp" id="mdp_id" required>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="mdp2_id">Confirmation du mot de passe</label>
                    <div class="control">
                        <input class="input" type="password" placeholder="Confirmez le mot de passe"
                               name="mdp2" id="mdp2_id" required>
                    </div>
                </div>


                <?php
                if(ConnexionUtilisateur::estAdministrateur()) {
                    echo '<div class="field mt-4">
                            <label class="checkbox">
                                <input type="checkbox" name="estAdmin" id="estAdmin_id">
                                <strong>Compte Administrateur</strong>
                            </label>
                        </div>';
                }
                ?>

                <div class="field mt-5">
                    <div class="control">
                        <button type="submit" class="button is-primary is-fullwidth is-medium">
                            <span>S'inscrire</span>
                        </button>
                    </div>
                </div>

                <div class="has-text-centered mt-4">
                    <a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion"
                       class="is-size-7 has-text-link">Déjà un compte ? Se connecter</a>
                </div>
            </fieldset>
        </form>
    </div>
</div>
