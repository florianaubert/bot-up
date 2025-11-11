<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\VoteMajoritaire;
use App\Vote\Modele\Repository\MentionRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Modele\Repository\VoteMajoritaireRepository;

class ControleurVoteMajoritaire extends ControleurGenerique {

    public static function afficherFormulaireCreation() : void {
        $idProposition = $_REQUEST['id'];
        $idQuestion = new PropositionRepository()->recupererIdQuestion($idProposition);
        $mentions = new MentionRepository()->recupererMentionParQuestionEnOrdre($idQuestion);
        self::afficherVue('vueGenerale.php', ['titre' => 'Formulaire de vote', 'cheminCorpsVue' => 'voteMajoritaire/formulaireCreation.php',
            "idProposition" => $idProposition, "mentions" => $mentions, "idQuestion" => $idQuestion]);
    }

    public static function creerDepuisFormulaire() : void {
        if (!isset($_REQUEST['idQuestion'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }
        if (!isset($_REQUEST['idProposition'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation");
        }
        if (!isset($_REQUEST['vote'])) {
            MessageFlash::ajouter("warning", "Vous devez donner votre vote");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation");
        }
        /*
        $votant = new UtilisateurRepository()->recupererParClePrimaire([$_REQUEST['login']]);
        if (is_null($votant)) {
            MessageFlash::ajouter("warning", "Utilisateur inconnu");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation");
        }*/
        $mention = new MentionRepository()->recupererIdMention($_REQUEST['idQuestion'], $_REQUEST['vote']);
        if (is_null($mention)) {
            MessageFlash::ajouter("warning", "Vote inconnu");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation");
        }
        $vote = new VoteMajoritaire($_REQUEST['idProposition'], $mention->getIdMention(), ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $retour = new VoteMajoritaireRepository()->ajouter($vote);
        if (!$retour) {
            MessageFlash::ajouter("warning", "Vote non enregistré");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }
        MessageFlash::ajouter("success", "Le vote a bien été enregistré");
        self::rediriger("proposition", "afficherListeParQuestion",['idQuestion'=>$_REQUEST["idQuestion"]]);
    }

    public static function afficherResultat() : void {
        if (!isset($_REQUEST['idQuestion'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $question = new QuestionRepository()->recupererParClePrimaire([$_REQUEST['idQuestion']]);
        $afficherClassement = $question->getAfficherClassement();
        $mentions = new MentionRepository()->recupererMentionParQuestionEnOrdre($_REQUEST['idQuestion']);
        $votes = new VoteMajoritaireRepository()->recupererParQuestion($_REQUEST['idQuestion']);
        $classement = new VoteMajoritaireRepository()->classement($votes, $_REQUEST['idQuestion']);
        self::afficherVue('vueGenerale.php', ['titre' => 'Formulaire de vote', 'cheminCorpsVue' => 'voteMajoritaire/resultat.php',
            "afficherClassement" => $afficherClassement, "classement" => $classement, "mentions" => $mentions]);
    }

}