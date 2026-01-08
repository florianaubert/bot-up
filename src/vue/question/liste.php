<?php

use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Lib\ConnexionUtilisateur;

/** @var string $sousTitre */
/** @var Question[] $questions */
/** @var boolean $estAdmin */
/** @var boolean $aLoginInconnu */
/** @var boolean[] $estOrga */
/** @var boolean $listePersonnelle */

?>
<div class="hero-section">
    <h1 class='title'><?php echo !empty($questions) ? $sousTitre : "Aucune Question"; ?></h1>
    <p class="hero-subtitle">Votez pour les questions</p>

    <form class="search-bar" action="controleurFrontal.php"
        method="<?= ConfigurationSite::getDebug() ? "get" : "post" ?>">
        <input type='hidden' name='controleur' value="Question">
        <input type='hidden' name='action' value='afficherListe'>
        <input class="input search-input is-large" type="text" required name="recherche"
            placeholder="Rechercher une question...">
        <button class="button search-button is-large" type="submit">🔍</button>
    </form>

    <?php if (!empty($tousLesMotsCles)): ?>
        <div class="stats-bar"
            style="width: 100%; max-width: 800px; margin: 0 auto; background-color: rgba(255, 255, 255, 0.9);">
            <p class="subtitle is-6 mb-2">Mots clés disponibles :</p>
            <div class="tags is-centered">
                <?php foreach ($tousLesMotsCles as $mot): ?>
                    <a href="controleurFrontal.php?controleur=Question&action=afficherListe&motCle=<?= rawurlencode($mot) ?>"
                        class="tag is-info is-light is-medium" style="cursor: pointer; text-decoration: none;">
                        <?= htmlspecialchars($mot) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$titre = "Liste de toutes les questions";
$idGrid = "questions-grid";
$idBtn = "btn-sort-date";
$messageVide = "Aucune question pour le moment";
$peutCreer = true;
$estListeParticipant = false;
require 'elements/listeQuestions.php';
?>

<?php require 'elements/popup.php'; ?>
<?php require 'elements/script.php'; ?>