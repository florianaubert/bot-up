<?php
/** @var bool   $afficherClassement */
/** @var array  $classement */
/** @var array  $mentions */
/** @var array  $breadcrumbs */

use App\Vote\Modele\Repository\VoteMajoritaireRepository;

?>
<div class="box">
    <?php if (!empty($classement)) : ?>
        <?php if ($afficherClassement): ?>
            <p class='title is-5'>Classement des propositions (Jugement majoritaire)</p>
            <table class='table is-striped' style='border: 1px solid black; text-align: center;'>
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
                <?php echo htmlspecialchars($classement[0]['proposition']);?>
            </p>
        <?php endif; ?>
    <?php else: ?>
        <p class="title is-5">Aucune Proposition n’est gagnante car aucun vote n’a été déposé.</p>
    <?php endif; ?>
</div>