<?php
/**@var string $titrePropositionGagnante*/

?>
<div class="box">
    <?php
    if ($titrePropositionGagnante !== '') {
        echo '<p class="title is-5">La Proposition Gagnante est : '
                . htmlspecialchars($titrePropositionGagnante, ENT_QUOTES, 'UTF-8')
                . '</p>';
    } else {
        echo '<p class="title is-5">Aucune Proposition n’est gagnante car aucun vote n’a été déposé.</p>';
    }
    ?>

</div>
