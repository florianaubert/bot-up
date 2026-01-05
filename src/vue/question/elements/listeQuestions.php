<?php
/** @var array $questions */
/** @var string $titre */
/** @var string $idGrid */
/** @var string $idBtn */
/** @var string $messageVide */
/** @var boolean $estAdmin */
/** @var boolean $aLoginInconnu */
/** @var boolean $listePersonnelle */
/** @var boolean $estListeParticipant */

use App\Vote\Lib\ConnexionUtilisateur;

$estListeParticipant = $estListeParticipant ?? false;
?>

<div class="stats-bar" style="margin-top: 2rem;">
    <div class="stat-item">
        <h1 class="is-3 subtitle">
            <?= $titre ?>
        </h1>
        <span class="stat-number">
            <?php echo sizeof($questions); ?>
        </span>
        <span class="stat-label"> Questions </span>
    </div>
    <div class="buttons">
        <button class="button is-info is-light btn-sort-date" data-target="<?= $idGrid ?>">
            Trier par ancienneté <span class="sort-icon" style="margin-left: 5px;">↓</span>
        </button>
        <a class="btn-create-primary"
           href='controleurFrontal.php?controleur=question&action=afficherFormulaireCreation'>
            + Nouvelle Question
        </a>
    </div>
</div>

<div class="questions-grid" id="<?= $idGrid ?>">
    <?php if (empty($questions)): ?>
        <div class="empty-state">
            <p class="empty-state-message">
                <?= $messageVide ?>
            </p>
        </div>
    <?php else: ?>
        <?php foreach ($questions as $question):
            if ($estListeParticipant) {
                $peutModif = false;
            } else {
                if (isset($estOrga) && is_array($estOrga) && isset($i)) {
                }
                $peutModif = (!$estAdmin) || ($estAdmin && !$aLoginInconnu);
            }
            $loginUser = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $estOrganisateur = $question->getLoginOrganisateur() === $loginUser;

            if ($estListeParticipant) {
                $peutModif = false;
            } else {
                $peutModif = (!$estAdmin && $estOrganisateur) || ($estAdmin && !$aLoginInconnu);
            }

            require 'questionCarte.php';
        endforeach; ?>
    <?php endif; ?>
</div>