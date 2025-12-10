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
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        if($question->getTypeScrutin() != 'vote_australien') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        if((new VoteAustralienRepository())->aVotePourQuestion($idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte())) {
            MessageFlash::ajouter("warning", "Vous avez déjà voté");
            self::rediriger("question", "afficherListe");
        }
        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Vote Question", 'url' => "null"],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => "Formulaire de vote",
            'propositions' => $propositions,
            'cheminCorpsVue' => 'voteAustralien/formulaireCreation.php',
            'idQuestion' => $idQuestion,
            'titreQuestion' => $question->getTitre(),
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public static function creerDepuisFormulaire() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        if($question->getTypeScrutin() != 'vote_australien') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        if((new VoteAustralienRepository())->aVotePourQuestion($idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte())) {
            MessageFlash::ajouter("warning", "Vous avez déjà voté");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['classement']) || $_REQUEST['classement'] == "") {
            MessageFlash::ajouter("warning", "Aucun classement renseigné");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        $classements = $_REQUEST['classement'];
        $classementsSansBlancs = array_filter(
            $classements,
            fn($v) => $v !== "0" && $v !== 0
        );
        if (count($classementsSansBlancs) !== count(array_unique($classementsSansBlancs)) || in_array('', $classementsSansBlancs, true)) {
            MessageFlash::ajouter("warning", "Deux propositions ont le même classement");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        foreach ($_REQUEST['classement'] as $idProposition => $classement) {
            $vote = new VoteAustralien($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte(), $classement);
            $retour = (new VoteAustralienRepository())->ajouter($vote);
            if (!$retour) {
                MessageFlash::ajouter("warning", "Vote non enregistré");
                self::rediriger("question", "afficherDetail");
            }
        }
        MessageFlash::ajouter("success", "Le vote a bien été comptabilisé");
        self::rediriger("question", "afficherDetail", ['idQuestion' => $idQuestion]);
    }

    public static function afficherResultat() : void {
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        if((new QuestionRepository())->recupererParClePrimaire([$idQuestion]) == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        $votes = (new VoteAustralienRepository())->recupererParQuestion($_REQUEST['idQuestion']);
        $idPropositionGagnante = (new VoteAustralienRepository())->voteAustralien($votes);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Résultat Question", 'url' => "null"],
        ];
        if ($idPropositionGagnante != null) {
            $titrePropositionGagnante = (new PropositionRepository())->recupererParClePrimaire([$idPropositionGagnante])->getTitreProposition();
        } else {
            $titrePropositionGagnante = "";
        }
        self::afficherVue('vueGenerale.php',
            ['titre' => 'Résultats',
            'cheminCorpsVue' => 'voteAustralien/resultat.php',
            "titrePropositionGagnante" => $titrePropositionGagnante,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public static function afficherFormulaireMiseAJour(){
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        if($question->getTypeScrutin() != 'vote_australien') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);
        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Vote Question", 'url' => "null"],
        ];
        self::afficherVue('vueGenerale.php', [
            'titre' => "Formulaire de modification vote",
            'propositions' => $propositions,
            'cheminCorpsVue' => 'voteAustralien/formulaireMiseAJour.php',
            'idQuestion' => $idQuestion,
            'titreQuestion' => $question->getTitre(),
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public static function mettreAJour() {
        self::verifierConnexion();
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        if($question->getTypeScrutin() != 'vote_australien') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['classement']) || $_REQUEST['classement'] == "") {
            MessageFlash::ajouter("warning", "Aucun classement renseigné");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        $classements = $_REQUEST['classement'];
        $classementsSansBlancs = array_filter(
            $classements,
            fn($v) => $v !== "0" && $v !== 0
        );
        if (count($classementsSansBlancs) !== count(array_unique($classementsSansBlancs)) || in_array('', $classementsSansBlancs, true)) {
            MessageFlash::ajouter("warning", "Deux propositions ont le même classement");
            self::rediriger("voteAustralien", "afficherFormulaireCreation");
        }
        foreach ($_REQUEST['classement'] as $idProposition => $classement) {
            $vote = new VoteAustralien($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte(), $classement);
            (new VoteAustralienRepository())->mettreAJour($vote);
        }
        MessageFlash::ajouter("success", "Vote modifié");
        self::rediriger("question", "afficherDetail", ['idQuestion' => $idQuestion]);
    }

}