<?php
/** @var string $nomGroupe */
/** @var string[] $membres */
$nomGroupeHTML = htmlspecialchars($nomGroupe);
$nomGroupeURL = rawurlencode($nomGroupe);
?>

<div class="columns is-centered">
    <div class="column is-6-desktop is-8-tablet">
        <div class="box has-text-centered">
            <h1 class="title is-3 mb-2">Groupe :
                <?= $nomGroupeHTML ?>
            </h1>

            <div class="content has-text-left mt-5">
                <h2 class="subtitle has-text-grey-dark is-5">Membres :</h2>
                <ul>
                    <?php foreach ($membres as $membre): ?>
                        <li>
                            <?= htmlspecialchars($membre) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="buttons is-centered mt-6">
                <a class="button is-info is-light"
                   href='controleurFrontal.php?controleur=groupe&action=afficherFormulaireMiseAJour&nomGroupe=<?= $nomGroupeURL ?>'>
                    <span>Modifier</span>
                </a>
                <a class="button is-danger is-light"
                   href='controleurFrontal.php?controleur=groupe&action=supprimer&nomGroupe=<?= $nomGroupeURL ?>'
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?');">
                    <span>Supprimer</span>
                </a>
            </div>
        </div>
    </div>
</div>