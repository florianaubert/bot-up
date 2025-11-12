<?php
use App\Vote\Configuration\ConfigurationSite;
/** @var int $idQuestion */
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="utilisateur">
    <input type="hidden" name="action" value="inscrireParticipant">
    <input type="hidden" name="idQuestion" value="<?= $idQuestion ?>">

    <fieldset class="box">
        <legend class="title is-4">Inscription participant :</legend>

        <div class="field">
            <label class="label" for="loginParticipant_id">Login Participant</label>
            <div class="control">
                <input class="input" type="text" placeholder="trombettonig" name="loginParticipant" id="loginParticipant_id" required>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>