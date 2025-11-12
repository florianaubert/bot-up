<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="proposition">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name='idQuestion' value='<?php /**@var string $idQuestion*/ echo $idQuestion ?>'>

    <fieldset class="box">
        <legend class="title is-4">Création d'une proposition pour la question <?php echo $idQuestion ?> :</legend>
        <?php /**var array $listeSections */ ?>
        <?php foreach ($listeSections as $section): ?>
        <div class="field">
            <label class="label" for="reponse_<?= $section->getId()?>"> <?php echo htmlspecialchars($section->getTitreSection()); ?> </label>
            <div class="control">
                <textarea class="textarea" id="reponse_<?= $section->getId()?>" name="reponse[]" placeholder="<?= $section->getCommentaireSection() ?>" rows="3" required></textarea>
                <input type="hidden" name="idSection[]" value="<?= $section->getId() ?>">
            </div>
        </div>
        <?php endforeach; ?>
        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Envoyer</button>
            </div>
        </div>
    </fieldset>
</form>