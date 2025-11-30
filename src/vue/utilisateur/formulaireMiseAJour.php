<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Utilisateur;
/**@var Utilisateur $utilisateur*/
?>
<form method="<?= ConfigurationSite::getDebug() ? "get" : "post" ?>" action="controleurFrontal.php">
    <input type="hidden" name ="controleur" value="utilisateur">
    <input type="hidden" name="action" value="mettreAJour">

    <fieldset class="box">
        <legend class="title is-4">Formulaire mise à jour :</legend>

        <div class="field">
            <label class="label" for="login_id">Login</label>
            <div class="control">
                <input class="input" type="text" value=<?= htmlspecialchars($utilisateur->getLogin()) ?>
                name="login" id="login_id" required readonly>
            </div>
        </div>

        <div class="field">
            <label class="label" for="nom_id">Nom</label>
            <div class="control">
                <input class="input" type="text" value="<?= htmlspecialchars($utilisateur->getNom()) ?>"
                       name="nom" id="nom_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="prenom_id">Prenom</label>
            <div class="control">

            </div>
            <input class="input" type="text" value="<?= htmlspecialchars($utilisateur->getPrenom()) ?>"
                   name="prenom" id="prenom_id" required>
        </div>

        <div class="field">
            <label class="label" for="dateNaissance_id">Date de Naissance</label>
            <div class="control">
                <input type="date" name="dateNaissance" id="dateNaissance_id" class="input" value="<?= $utilisateur->getDateNaissance()->format('Y-m-d')?>" readonly>
            </div>
        </div>

        <div class="field">
            <label class="label" for="email_id">Email</label>
            <div class="control">
                <input class="input" type="email" value="<?= htmlspecialchars($utilisateur->getEmail()) ?>"
                       name="email" id="email_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="mdpAncien_id">Ancien mot de passe</label>
            <div class="control">
                <input class="input" type="password" name="mdpAncien" id="mdpAncien_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="mdp_id">Nouveau mot de passe</label>
            <div class="control">
                <input class="input" type="password" name="mdp" id="mdp_id" required>
            </div>
        </div>

        <div class="field">
            <label class="label" for="mdp2_id">Vérification du mot de passe</label>
            <div class="control">
                <input class="input" type="password" name="mdp2" id="mdp2_id" required>
            </div>
        </div>

        <?php
        if(ConnexionUtilisateur::estAdministrateur()) {
            echo'<div class="field">
                    <label class="label" for="estAdmin_id">Administrateur</label>
                    <div class="control">
                        <input type="checkbox" name="estAdmin" id="estAdmin_id"';
            if(!$utilisateur->getEstAdmin()) {
                echo '>';
            }
            else {
                echo ' checked>';
            }
            echo '</div>
                </div>';
        }
        ?>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>