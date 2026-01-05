<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
/** @var boolean $estAdmin */
/** @var boolean $estOrga */
/** @var boolean $aLoginInconnu */
/** @var boolean $listePersonnelle */
/** @var boolean $peutModif */

$titreHTML = htmlspecialchars($question->getTitre());
$idQuestionURL = rawurlencode($question->getIdQuestion());
$dateVoteFin = $question->getDateVoteFin()->format("Y-m-d");
$estFini = strtotime($dateVoteFin) <= time();
?>

<?php if (!$question->isPrive() || $listePersonnelle): ?>
    <div class='box'>
        <?php if ($estFini): ?>
            <span class='button is-success is-light'
                  style='position: absolute; top: 1.5rem; right: 1.5rem; cursor: default;'>FINI</span>
        <?php endif; ?>

        <p class='subtitle'>
            <?= $titreHTML; ?>
        </p>
        <p class='content'>Organisateur/Organisatrice : <?= $question->getLoginOrganisateur() ?></p>

        <div class='buttons'>
            <a class='button is-link is-light'
               href='controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion=<?= $idQuestionURL ?>'>
                Voir Détails
            </a>

            <?php
            if ($peutModif && !$estFini): ?>
                <a class='button is-warning is-light'
                   href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&idQuestion=<?= $idQuestionURL ?>'>
                    Modifier
                </a>
                <a class='button is-warning is-light'
                   href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionParticipant&idQuestion=<?= $idQuestionURL ?>'>
                    Inscrire Participant
                </a>
                <a class='button is-danger is-light btn-delete-question'
                   data-href='controleurFrontal.php?controleur=question&action=supprimer&idQuestion=<?= $idQuestionURL ?>'
                   href='#'>
                    Supprimer
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>