<?php
use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Proposition;

/**@var Proposition[] $propositions*/
/**@var int $idQuestion*/
/**@var string $titreQuestion*/
?>
<form method="<?= ConfigurationSite::getDebug()?"get":"post"?>" action="controleurFrontal.php">
    <input type='hidden' name ='controleur' value="voteAustralien">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <input type='hidden' name="idQuestion" value='<?=$idQuestion?>'>

    <fieldset class="box">
        <legend class="title is-4">Votre classement des propositions pour la question : <?= htmlspecialchars($titreQuestion) ?></legend>
        <?php
        $nbPropositions = count($propositions);
        $classements = range(1, $nbPropositions);
        foreach ($propositions as $proposition): ?>
            <div class="field">
                <label class="subtitle is-5 has-text-weight-bold" for="classement_<?= $proposition->getIdProposition() ?>">
                    Proposition : <?= htmlspecialchars($proposition->getTitreProposition()) ?>
                </label>
                <div class="control">
                    <select name="classement[<?= $proposition->getIdProposition() ?>]" id="classement_<?= $proposition->getIdProposition() ?>" required>
                        <option value="">Choisir classement...</option>
                        <option value="0">Blanc</option>
                        <?php foreach ($classements as $num): ?>
                            <option value="<?= $num ?>"><?= $num ?></option>
                        <?php endforeach; ?>
                    </select>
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

<script>
    const selects = document.querySelectorAll('select[id^="classement_"]');
    const n = <?= count($propositions) ?>;

    function calculerContraintes() {
        const valeurs = Array.from(selects).map(s => s.value);

        const blancs = valeurs.filter(v => v === "0").length;
        const choisis = valeurs
            .filter(v => v !== "" && v !== "0")
            .map(v => parseInt(v));

        const max = n - blancs;

        return { blancs, choisis, max };
    }

    function appliquerContraintes() {
        const { blancs, choisis, max } = calculerContraintes();
        const plusGrandChoisi = choisis.length > 0 ? Math.max(...choisis) : null;

        const blancAutorise = !(plusGrandChoisi === max);
        // 🚨 NOUVEAU : si max est utilisé, aucun "blanc" ne doit être autorisé

        selects.forEach(select => {
            const valeurActuelle = select.value;

            Array.from(select.options).forEach(opt => {
                const val = opt.value;

                // Option "Choisir classement..."
                if (val === "") {
                    opt.disabled = false;
                    return;
                }

                // Gestion du BLANC
                if (val === "0") {

                    // 🚨 NOUVEAU : désactive blanc si max est utilisé
                    if (!blancAutorise && valeurActuelle !== "0") {
                        opt.disabled = true;
                        return;
                    }

                    opt.disabled = false;
                    return;
                }

                const rang = parseInt(val);

                // Règle 1 : interdire rangs > max
                if (rang > max && val !== valeurActuelle) {
                    opt.disabled = true;
                    return;
                }

                // Règle 2 : interdire doublons
                if (choisis.includes(rang) && val !== valeurActuelle) {
                    opt.disabled = true;
                    return;
                }

                opt.disabled = false;
            });
        });
    }

    // Mise à jour quand on change une valeur
    selects.forEach(select => select.addEventListener('change', appliquerContraintes));

    // Mise à jour avant ouverture du menu
    selects.forEach(select => {
        select.addEventListener('mousedown', appliquerContraintes);
        select.addEventListener('focus', appliquerContraintes);
    });

    appliquerContraintes();
</script>