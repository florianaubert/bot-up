<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Mention;

/**@var int $idProposition*/
/**@var string $titreProposition*/
/**@var Mention[] $mentions*/
/**@var int $idQuestion*/
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="voteMajoritaire">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name="idQuestion" value='<?=$idQuestion?>'>
    <input type='hidden' name='idProposition' value='<?php echo $idProposition; ?>'>

    <fieldset class="box">
        <legend class="title is-4">Vote pour la proposition : <?= htmlspecialchars($titreProposition) ?></legend>
        <div class="field">
            <label class="subtitle is-5 has-text-weight-bold" for="vote">Choisissez une mention : </label>
            <div class="control">
                <select name="vote" id="vote">
                    <?php
                    $mentions = array_reverse($mentions);
                    foreach ($mentions as $mention): ?>
                        <option value="<?=htmlspecialchars($mention)?>"><?=htmlspecialchars($mention)?></option>
                    <?php endforeach?>
                </select>
            </div>
        </div>
        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>