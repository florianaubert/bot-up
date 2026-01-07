<?php
/** @var array $groupes */

?>
<div class="stats-bar" style="margin-top: 2rem;">
    <div class="stat-item">
        <h1 class="is-3 subtitle">Mes Groupes</h1>
        <span class="stat-number">
            <?php echo sizeof($groupes); ?>
        </span>
        <span class="stat-label"> Groupes </span>
    </div>
    <div class="buttons">
        <a class="btn-create-primary"
           href='controleurFrontal.php?controleur=groupe&action=afficherFormulaireCreationGroupe'>
            + Nouveau Groupe
        </a>
    </div>
</div>

<div class="questions-grid">
    <?php if (empty($groupes)): ?>
        <div class="empty-state">
            <p class="empty-state-message">
                Vous ne faites partie d'aucun groupe.
            </p>
        </div>
    <?php else: ?>
        <?php foreach ($groupes as $groupe): ?>
            <div class="box">
                <p class="subtitle">
                    <?= htmlspecialchars($groupe->getNomGroupe()) ?>
                </p>
                <p class="content">
                    <span class="tag is-info is-light">Membre</span>
                </p>
                <div class="buttons is-centered mt-4">
                    <a class="button is-small is-info is-light"
                       href='controleurFrontal.php?controleur=groupe&action=afficherDetail&nomGroupe=<?= rawurlencode($groupe->getNomGroupe()) ?>'>
                        Détails
                    </a>
                    <a class="button is-small is-warning is-light"
                       href='controleurFrontal.php?controleur=groupe&action=afficherFormulaireMiseAJour&nomGroupe=<?= rawurlencode($groupe->getNomGroupe()) ?>'>
                        Modifier
                    </a>
                    <a class="button is-small is-danger is-light"
                       href='controleurFrontal.php?controleur=groupe&action=supprimer&nomGroupe=<?= rawurlencode($groupe->getNomGroupe()) ?>'
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?');">
                        Supprimer
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>