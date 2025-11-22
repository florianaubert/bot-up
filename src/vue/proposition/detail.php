<?php

/** @var string  $titreQuestion */
/** @var string $idProposition */
/** @var array $listeTextesReponses */
// Idéalement chaque Réponse a une méthode getSection() ou getTitreSection() pour afficher l’intitulé.

$titreHTML = htmlspecialchars($titreQuestion);
$idPropositionHTML = htmlspecialchars($idProposition);
?>

<div class="box">
    <p class="title is-5">Proposition <?= $idPropositionHTML ?> pour la question : <?php echo "$titreHTML ?"; ?></p>
    <hr>
    <?php
        for($i = 0; $i < sizeof($listeTextesReponses); $i++){
            $texteReponseHTML = htmlspecialchars($listeTextesReponses[$i]);
            echo "<p class='content'>$texteReponseHTML</p>";
        }
    ?>
</div>
