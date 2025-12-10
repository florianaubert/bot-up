<?php

/** @var string  $titreQuestion */
/** @var string $titreProposition */
/** @var array $listeTextesReponses */
/** @var array $listeTextesSections */
/** @var array $listeCommentairesSections */
// Idéalement chaque Réponse a une méthode getSection() ou getTitreSection() pour afficher l’intitulé.

$titreHTML = htmlspecialchars($titreQuestion);
$titrePropositionHTML = htmlspecialchars($titreProposition);
?>

<div class="box">
    <p class="title is-5">Proposition '<?= $titrePropositionHTML ?>' pour la question : <?php echo "$titreHTML ?"; ?></p>
    <hr>
    <?php
        for($i = 0; $i < sizeof($listeTextesReponses); $i++){
            $texteReponseHTML = htmlspecialchars($listeTextesReponses[$i]);
            $titreSectionHTML = htmlspecialchars($listeTextesSections[$i]);
            $commentaireSectionHTML = htmlspecialchars($listeCommentairesSections[$i]);

            echo "<p class='subtitle is-5 has-text-weight-bold'> $titreSectionHTML </p>";
            if ($commentaireSectionHTML != "") {
                echo "<p class='subtitle is-6'> ($commentaireSectionHTML) </p>";
            }
            echo "<p class='content'>$texteReponseHTML</p>";
        }
    ?>
</div>
