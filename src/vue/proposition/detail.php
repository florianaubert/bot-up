<?php
/** @var \App\Vote\Modele\DataObject\Proposition $proposition */
/** @var \App\Vote\Modele\DataObject\Reponse[] $listeReponses */
// On suppose la variable $listeReponses passée à la vue ou récupérable via une méthode.
// Idéalement chaque Réponse a une méthode getSection() ou getTitreSection() pour afficher l’intitulé.

$idQuestionHTML = htmlspecialchars($proposition->getIdQuestion());
$idPropositionHTML = htmlspecialchars($proposition->getId());
?>

<div class="box">
    <p class="title is-5">Proposition <?= $idPropositionHTML ?> pour la question <?php echo $idQuestionHTML; ?></p>
    <hr>
    <?php foreach ($listeReponses as $reponse) : ?>
        <?php
        $texteReponseHTML = htmlspecialchars($reponse->getTexteReponse());
        echo "<p class='content'> $texteReponseHTML </p>"?>
    <?php endforeach; ?>
</div>
