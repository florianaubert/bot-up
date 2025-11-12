<?php

/** @var \App\Vote\Modele\DataObject\Proposition $proposition */
/** @var \App\Vote\Modele\DataObject\Reponse[] $listeReponses */
/** @var string  $titreQuestion */
// On suppose la variable $listeReponses passée à la vue ou récupérable via une méthode.
// Idéalement chaque Réponse a une méthode getSection() ou getTitreSection() pour afficher l’intitulé.

$titreHTML = htmlspecialchars($titreQuestion);
$idPropositionHTML = htmlspecialchars($proposition->getId());
?>

<div class="box">
    <p class="title is-5">Proposition <?= $idPropositionHTML ?> pour la question : <?php echo "$titreHTML ?"; ?></p>
    <hr>
    <?php foreach ($listeReponses as $reponse) : ?>
        <?php
        $texteReponseHTML = htmlspecialchars($reponse->getTexteReponse());
        echo "<p class='content'> $texteReponseHTML </p>"?>
    <?php endforeach; ?>
</div>
