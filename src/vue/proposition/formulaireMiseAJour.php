<?php
use App\Vote\Configuration\ConfigurationSite;
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="proposition">
    <input type="hidden" name="action" value="mettreAJour">
    <input type="hidden" name="idProposition" value="<?php echo htmlspecialchars($proposition->getId()); ?>">
    <input type="hidden" name="idQuestion" value="<?php echo htmlspecialchars($proposition->getIdQuestion()); ?>">

    <fieldset class="box">
        <legend class="title is-4">Modification de la proposition <?= htmlspecialchars($proposition->getId()); ?></legend>
        <?php /** @var array $listeReponses */
        foreach ($listeReponses as $reponse): ?>
        <div class="field">
            <label class="label" for="reponse_<?php echo $reponse->getIdSection(); ?>">
                Section ID: <?php echo htmlspecialchars($reponse->getIdSection()); ?>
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
