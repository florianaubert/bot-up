<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Proposition;

/** @var Proposition $proposition */
$titrePropositionHTML = htmlspecialchars($proposition->getTitreProposition());
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="utilisateur">
    <input type="hidden" name="action" value="inscrireCoAuteur">
    <input type="hidden" name="idProposition" value="<?= $proposition->getIdProposition() ?>">

    <fieldset class="box">
        <legend class="title is-4">Inscription Co-Auteur pour la Proposition : <?= $titrePropositionHTML ?></legend>

        <div class="field">
            <label class="label" for="loginCoAuteur_id">Login Co-Auteur</label>
            <div class="control">
                <input class="input" type="text" placeholder="trombettonig" name="loginCoAuteur" id="loginCoAuteur_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>