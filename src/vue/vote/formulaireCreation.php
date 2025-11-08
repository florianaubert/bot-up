<?php
use App\Vote\Configuration\ConfigurationSite;
/**@var int $idProposition*/
/**@var array $mentions*/
/**@var int $idQuestion*/
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="vote">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name="idQuestion" value='<?=$idQuestion?>'>
    <input type='hidden' name='idProposition' value='<?php echo $idProposition; ?>'>

    <fieldset class="box">
        <legend class="title is-4">Vote pour la proposition <?php echo $idProposition ?> :</legend>
        <div class="field">
            <label class="label" for="vote">Votre vote : </label>
            <div class="control">
                <select name="vote" id="vote">
                    <?php
                    $i = 1;
                    foreach ($mentions as $mention): ?>
                        <option value="<?=$i?>"><?=htmlspecialchars($mention)?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="label" for="login">Login</label>
            <div class="control">
                <input class="input" type="text" name="login" id="login" required>
            </div>
        </div>
        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>