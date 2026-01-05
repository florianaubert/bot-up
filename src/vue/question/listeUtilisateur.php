<?php

use App\Vote\Configuration\ConfigurationSite;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Lib\ConnexionUtilisateur;

/** @var string $sousTitre */
/** @var Question[] $questionsOrganisateur */
/** @var Question[] $questionsParticipant */
/** @var Question[] $questionsAuteur */
/** @var Question[] $questionsCoAuteur */
/** @var boolean $estAdmin */
/** @var boolean $aLoginInconnu */
/** @var boolean[] $estOrga */
/** @var boolean $listePersonnelle */

?>
<div class="hero-section">
    <h1 class='title'><?= $sousTitre ?></h1>
    <p class="hero-subtitle">Gérez vos questions</p>
</div>

<?php
//liste organisateur
$questions = $questionsOrganisateur;
$titre = "Questions dont vous êtes l'organisateur";
$idGrid = "questions-grid-organisateur";
$idBtn = "btn-sort-organisateur";
$messageVide = "Aucune question en tant qu'organisateur/trice";
$estListeParticipant = false;
require 'elements/listeQuestions.php';

//liste auteur
$questions = $questionsAuteur;
$titre = "Questions dont vous êtes un auteur";
$idGrid = "questions-grid-auteur";
$idBtn = "btn-sort-auteur";
$messageVide = "Aucune question en tant qu'auteur/trice";
$estListeParticipant = false;
require 'elements/listeQuestions.php';

//liste co auteur
$questions = $questionsCoAuteur     ;
$titre = "Questions dont vous êtes un co auteur";
$idGrid = "questions-grid-coauteur";
$idBtn = "btn-sort-coauteur";
$messageVide = "Aucune question en tant que co auteur/trice";
$estListeParticipant = false;
require 'elements/listeQuestions.php';

//liste participant
$questions = $questionsParticipant;
$titre = "Questions dont vous êtes participant";
$idGrid = "questions-grid-participant";
$idBtn = "btn-sort-participant";
$messageVide = "Aucune question en tant que participant/e";
$estListeParticipant = true;
require 'elements/listeQuestions.php';
?>

<?php require 'elements/popup.php'; ?>
<?php require 'elements/script.php'; ?>
