<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\VoteAustralien;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\VoteAustralienRepository;
use App\Vote\Service\Service;

class ControleurVoteAustralien extends ControleurGenerique {

    /**
     * affiche le formulaire de création d'un vote australien ou bien la liste de toutes les questions
     * si les informations requises ne sont pas conformes
     * @return void
     */
    public static function afficherFormulaireCreation() : void {
        list($idQuestion, $question) = self::verificationCreation();

        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Vote Question", 'url' => "null"],
        ];

        self::afficherVueGenerale([
            'titre' => "Formulaire de vote",
            'propositions' => $propositions,
            'cheminCorpsVue' => 'voteAustralien/formulaireCreation.php',
            'idQuestion' => $idQuestion,
            'titreQuestion' => $question->getTitre(),
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * crée un vote australien ou bien affiche la liste de toutes les questions
     * si les informations requises ne sont pas conformes
     * @return void
     */
    public static function creerDepuisFormulaire() : void {
        list($idQuestion, $question) = self::verificationCreation();
        if (Service::absentDansQueryStringOuNul('classement')) {
            MessageFlash::ajouter("warning", "Aucun classement renseigné");
            self::redirigerVersFormulairecreationVoteAustralien();
        }
        $classements = $_REQUEST['classement'];
        $classementsSansBlancs = array_filter(
            $classements,
            fn($v) => $v !== "0" && $v !== 0
        );
        if (count($classementsSansBlancs) !== count(array_unique($classementsSansBlancs)) || in_array('', $classementsSansBlancs, true)) {
            MessageFlash::ajouter("warning", "Deux propositions ont le même classement");
            self::redirigerVersFormulairecreationVoteAustralien();
        }
        foreach ($classements as $idProposition => $classement) {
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

    /**
     * affiche le résultat d'une question
     * affiche la liste de toutes les questions si le paramètre idQuestion du query string n'est pas conforme
     * ou s'il ne correspond à aucune question de la BDD
     * @return void
     */
    public static function afficherResultat() : void {
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::verifierQuestionExiste($question);
        $votes = (new VoteAustralienRepository())->recupererParQuestion($idQuestion);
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
        self::afficherVueGenerale([
            'titre' => 'Résultats',
            'cheminCorpsVue' => 'voteAustralien/resultat.php',
            "titrePropositionGagnante" => $titrePropositionGagnante,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * redirige vers le formulaire de création d'un vote australien
     * @return void
     */
    public static function redirigerVersFormulairecreationVoteAustralien(): void
    {
        self::rediriger("voteAustralien", "afficherFormulaireCreation");
    }

    /**
     * affiche la liste des questions si l'utilisateur n'est pas connecté ou que le paramètre
     * idQuestion du query string n'est pas conforme ou si le vote n'est pas australien ou si l'utilisateur connecté
     * ne participe pas à la question
     * @return array la question et son id
     */
    public static function verificationCreationOuMiseAJour() : array
    {
        self::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::verifierQuestionExiste($question);
        if($question->getTypeScrutin() != 'vote_australien') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::redirigerVersVueListeQuestions();
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::redirigerVersVueListeQuestions();
        }
        return array($idQuestion, $question);
    }

    /**
     * affiche la liste des questions si l'utilisateur n'est pas connecté ou que le paramètre
     * idQuestion du query string n'est pas conforme ou si le vote n'est pas australien ou si l'utilisateur connecté
     * ne participe pas à la question ou s'il a déjà voté
     * @return array la question et son id
     */
    public static function verificationCreation(): array
    {
        list($idQuestion, $question) = self::verificationCreationOuMiseAJour();
        if ((new VoteAustralienRepository())->aVotePourQuestion($idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte())) {
            MessageFlash::ajouter("warning", "Vous avez déjà voté");
            self::redirigerVersVueListeQuestions();
        }
        return array($idQuestion, $question);
    }

    public static function afficherFormulaireMiseAJour(){
        self::verificationCreationOuMiseAJour();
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
        self::verificationCreationOuMiseAJour();
        if (Service::absentDansQueryStringOuNul('classement')) {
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