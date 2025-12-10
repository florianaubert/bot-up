<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\DataObject\Section;

/** @var Proposition $proposition */
/** @var Reponse[] $reponses */
/** @var Section[] $sections */
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="proposition">
    <input type="hidden" name="action" value="mettreAJour">
    <input type="hidden" name="idProposition" value="<?php echo htmlspecialchars($proposition->getIdProposition()); ?>">
    <input type="hidden" name="idQuestion" value="<?php echo htmlspecialchars($proposition->getIdQuestion()); ?>">

    <fieldset class="box">
        <legend class="title is-4">Modification de la Proposition : <?= htmlspecialchars($proposition->getTitreProposition()); ?></legend>
        <div class="field">
            <label class="label" for="titreProposition_id"> Titre de la Proposition </label>
            <div class="control">
                <textarea class="input" id="titreProposition_id" name="titreProposition" rows="3" ><?php echo htmlspecialchars($proposition->getTitreProposition()); ?></textarea>
            </div>
        </div>
        <?php
        foreach ($reponses as $index => $reponse): ?>
        <div class="field">
            <label class="label" for="reponse_<?php echo $reponse->getIdSection(); ?>">
                Section : <?php echo htmlspecialchars($sections[$index]->getTitreSection()); ?>
            </label>
            <div class="control">
            <textarea
                    class="textarea"
                    id="reponse_<?php echo $reponse->getIdSection(); ?>"
                    name="reponse[<?php echo $reponse->getIdSection(); ?>]"
                    rows="3"
                    required><?php echo htmlspecialchars($reponse->getTexteReponse()); ?></textarea>
                <input type="hidden" name="idSection[<?php echo $reponse->getIdSection(); ?>]" value="<?php echo $reponse->getIdSection(); ?>">
            </div>
        </div>
        <?php endforeach; ?>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Mettre à jour</button>
            </div>
        </div>
    </fieldset>
</form>
