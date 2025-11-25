<?php
/** @var bool   $afficherClassement */
/** @var array  $classement */
/** @var array  $mentions */
/** @var array  $breadcrumbs */

use App\Vote\Modele\Repository\VoteMajoritaireRepository;

?>
<div class="box">
    <?php if ($afficherClassement): ?>
        <p class='title is-5'>Classement des propositions (Jugement majoritaire)</p>
        <table class='table is-striped' border='1' cellpadding='6' cellspacing='0' style='border-collapse: collapse; text-align: center;'>
            <tr>
                <th class='titreTable'>Proposition</th>
                <th class='titreTable'>Rang</th>
                <th class='titreTable'>Médiane</th>
            </tr>
            <?php foreach ($classement as $ligne): ?>
                <tr>
                    <td class='valeurTable'><?= htmlspecialchars($ligne['proposition']) ?></td>
                    <td class='valeurTable'><?= htmlspecialchars($ligne['rang']) ?></td>
                    <td class='valeurTable'><?= htmlspecialchars($ligne['mediane']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table><br>
    <?php else: ?>
        <p class="title is-5">
            La Proposition Gagnante est :
            <?php
            if (!empty($classement)) {
                echo htmlspecialchars($classement[0]['proposition']);
            }
            ?>
        </p>
    <?php endif; ?>
</div>