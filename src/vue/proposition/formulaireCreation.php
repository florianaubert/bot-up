<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;

/** @var Section[] $listeSections*/
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="proposition">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name='idQuestion' value='<?php /**@var Question $question*/ echo $question->getIdQuestion(); ?>'>

    <fieldset class="box">
        <legend class="title is-4">Création d'une proposition pour la question : <?php $titreQuestionHTML=htmlspecialchars($question->getTitre()); echo $titreQuestionHTML ?></legend>
        <div class="field">
            <label class="label" for="titreProposition_id"> Titre de la Proposition </label>
            <div class="control">
                <textarea class="input" id="titreProposition_id" name="titreProposition" rows="3" required></textarea>
            </div>
        </div>
        <?php /**var array $listeSections */ ?>
        <?php foreach ($listeSections as $section): ?>
        <div class="field">
            <label class="label" for="reponse_<?= $section->getIdSection()?>"> <?php echo htmlspecialchars($section->getTitreSection()); ?> </label>
            <div class="control">
                <textarea class="textarea" id="reponse_<?= $section->getIdSection()?>" name="reponse[]" placeholder="<?= $section->getCommentaireSection() ?>" rows="3" required></textarea>
                <input type="hidden" name="idSection[]" value="<?= $section->getIdSection() ?>">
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