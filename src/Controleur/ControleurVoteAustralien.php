<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\VoteAustralien;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Modele\Repository\VoteAustralienRepository;

class ControleurVoteAustralien extends ControleurGenerique {

    public static function afficherFormulaireCreation() : void {
        if(isset($_REQUEST['idQuestion'])){
            $idQuestion = $_REQUEST['idQuestion'];
            $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
            if($question != null) {
                $propositions = new PropositionRepository()->recupererParIdQuestion($idQuestion);
                self::afficherVue('vueGenerale.php', [
                    'titre' => "Formulaire de vote",
                    'propositions' => $propositions,
                    'cheminCorpsVue' => 'voteAustralien/formulaireCreation.php',
                    'idQuestion' => $idQuestion,
                ]);
            }
            else {
                MessageFlash::ajouter("warning", "La question n'existe pas");
                self::rediriger("question", "afficherListe");
            }
        }
        else {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function creerDepuisFormulaire() : void {
        if (!isset($_REQUEST['idQuestion'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        /*$votant = new UtilisateurRepository()->recupererParClePrimaire([$_REQUEST['login']]);
        if (is_null($votant)) {
            MessageFlash::ajouter("warning", "Utilisateur inconnu");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }*/
        if (!isset($_REQUEST['classement'])) {
            MessageFlash::ajouter("warning", "Aucun classement renseigné");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        $classements = $_REQUEST['classement'];
        if (count($classements) !== count(array_unique($classements)) || in_array('', $classements, true)) {
            MessageFlash::ajouter("warning", "Deux propositions ont le même classement");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        foreach ($_REQUEST['classement'] as $idProposition => $classement) {
            $vote = new VoteAustralien($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte(), $classement);
            $retour = new VoteAustralienRepository()->ajouter($vote);
            if (!$retour) {
                MessageFlash::ajouter("warning", "Vote non enregistré");
                self::rediriger("question", "afficherDetail");
            }
        }
        MessageFlash::ajouter("success", "Le vote a bien été comptabilisé");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherResultat() : void {
        if (!isset($_REQUEST['idQuestion'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $votes = new VoteAustralienRepository()->recupererParQuestion($_REQUEST['idQuestion']);
        $gagnant = new VoteAustralienRepository()->voteAustralien($votes);
        self::afficherVue('vueGenerale.php', ['titre' => 'Formulaire de vote', 'cheminCorpsVue' => 'voteAustralien/resultat.php',
            "gagnant" => $gagnant]);
    }

}