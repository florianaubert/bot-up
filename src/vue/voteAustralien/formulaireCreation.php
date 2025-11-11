<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Proposition;

/**@var Proposition[] $propositions*/
/**@var int $idQuestion*/
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="voteAustralien">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name="idQuestion" value='<?=$idQuestion?>'>

    <fieldset class="box">
        <legend class="title is-4">Votre classement des propositions pour la question <?= $idQuestion ?> :</legend>
        <?php
        $nbPropositions = count($propositions);
        $classements = range(1, $nbPropositions);
        foreach ($propositions as $proposition): ?>
            <div class="field mb-2">
                <label class="label" for="classement_<?= $proposition->getId() ?>">
                    Proposition <?= htmlspecialchars($proposition->getId()) ?>
                </label>
                <div class="control">
                    <select name="classement[<?= $proposition->getId() ?>]" id="classement_<?= $proposition->getId() ?>" required>
                        <option value="">Choisir classement...</option>
                        <?php foreach ($classements as $num): ?>
                            <option value="<?= $num ?>"><?= $num ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endforeach; ?>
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

<script>
    document.querySelectorAll('select[id^="classement_"]').forEach(function(select) {
        select.addEventListener('change', function() {
            var choisis = Array.from(document.querySelectorAll('select[id^="classement_"]')).map(s => s.value).filter(val => val !== "");
            document.querySelectorAll('select[id^="classement_"]').forEach(function(s2) {
                Array.from(s2.options).forEach(function(opt) {
                    opt.disabled = false;
                    // On ne masque pas la valeur sélectionnée sur ce select
                    if (choisis.includes(opt.value) && s2.value !== opt.value && opt.value !== "") {
                        opt.disabled = true;
                    }
                });
            });
        });
    });
</script>
