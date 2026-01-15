<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\VoteMajoritaire;
use App\Vote\Modele\Repository\MentionRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\VoteMajoritaireRepository;
use App\Vote\Strategie\ScrutinMajoritaire;
use App\Vote\Service\Service;

class ControleurVoteMajoritaire extends ControleurGenerique {

    /**
     * affiche le formulaire de création d'un vote australien ou bien la liste de toutes les questions
     * si les informations requises ne sont pas conformes
     * @return void
     */
    public static function afficherFormulaireCreation() : void {
        ControleurGenerique::verifierConnexionEtIdProposition();
        $idProposition = $_REQUEST['idProposition'];
        /** @var Question $question */
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        self::verifierPropositionExiste($proposition);
        $idQuestion = (new PropositionRepository())->recupererIdQuestion($idProposition);
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);

        if($question->getTypeScrutin() != 'jugement_majoritaire') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if((new VoteMajoritaireRepository())->aVote($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte())) {
            MessageFlash::ajouter("warning", "Vous avez déjà voté pour cette proposition");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }

        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Vote Question", 'url' => "null"],
        ];

        self::afficherVueGenerale([
            'titre' => 'Formulaire de vote',
            'cheminCorpsVue' => 'voteMajoritaire/formulaireCreation.php',
            "idProposition" => $idProposition,
            "titreProposition" => (new PropositionRepository())->recupererParClePrimaire([$idProposition])->getTitreProposition(),
            "mentions" => $mentions,
            "idQuestion" => $idQuestion,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * crée un vote australien ou bien affiche la liste de toutes les questions
     * si les informations requises ne sont pas conformes
     * @return void
     */
    public static function creerDepuisFormulaire() : void {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::verifierQuestionExiste($question);

        if($question->getTypeScrutin() != 'jugement_majoritaire') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        self::verifierIdProposition();
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        self::verifierPropositionExiste($proposition);
        if((new VoteMajoritaireRepository())->aVote($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte())) {
            MessageFlash::ajouter("warning", "Vous avez déjà voté pour cette proposition");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if (Service::absentDansQueryStringOuNul('vote')) {
            MessageFlash::ajouter("warning", "Vous n'avez pas attribué de mention");
            self::redirigerVersFormulaireCreationVoteMajoritaire($idProposition);
        }
        $mention = (new MentionRepository())->recupererIdMention($idQuestion, $_REQUEST['vote']);
        if (is_null($mention)) {
            MessageFlash::ajouter("warning", "Vote inconnu");
            self::redirigerVersFormulaireCreationVoteMajoritaire($idProposition);
        }
        $vote = new VoteMajoritaire($idProposition, $mention->getIdMention(), ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $retour = (new VoteMajoritaireRepository())->ajouter($vote);
        if (!$retour) {
            MessageFlash::ajouter("warning", "Vote non enregistré");
            self::redirigerVersFormulaireCreationProposition();
        }
        MessageFlash::ajouter("success", "Le vote a bien été enregistré");
        self::redirigerVersListePropositionsParQuestion($idQuestion);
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
        $afficherClassement = $question->getAfficherClassement();
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);
        $voteRepo = new VoteMajoritaireRepository();
        $votes = $voteRepo->recupererParQuestion($idQuestion);
        $scrutinMajoritaire = new ScrutinMajoritaire();
        $classementDetaille = $scrutinMajoritaire->tableauResultatClassement($votes, $idQuestion);
        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Résultat Question", 'url' => "null"],
        ];
        self::afficherVueGenerale([
            'titre' => 'Résultats',
            'cheminCorpsVue' => 'voteMajoritaire/resultat.php',
            "afficherClassement" => $afficherClassement,
            "classement" => $classementDetaille,
            "mentions" => $mentions,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * redirige vers le formulaire de création d'un vote majoriataire
     * @param int $idProposition
     * @return void
     */
    public static function redirigerVersFormulaireCreationVoteMajoritaire(int $idProposition): void
    {
        self::rediriger("voteMajoritaire", "afficherFormulaireCreation", ['idProposition' => $idProposition]);
    }

    public static function afficherFormulaireMiseAJour(){
        self::verifierConnexion();
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        if((new PropositionRepository())->recupererParClePrimaire([$idProposition]) == null) {
            MessageFlash::ajouter("warning", "Proposition inexistante");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = (new PropositionRepository())->recupererIdQuestion($idProposition);
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question->getTypeScrutin() != 'jugement_majoritaire') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);
        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Modification Vote Question", 'url' => "null"],
        ];
        self::afficherVue('vueGenerale.php',
            ['titre' => 'Formulaire de modification vote',
                'cheminCorpsVue' => 'voteMajoritaire/formulaireMiseAJour.php',
                "idProposition" => $idProposition,
                "titreProposition" => (new PropositionRepository())->recupererParClePrimaire([$idProposition])->getTitreProposition(),
                "mentions" => $mentions,
                "idQuestion" => $idQuestion,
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
        if((new QuestionRepository())->recupererParClePrimaire([$idQuestion]) == null) {
            MessageFlash::ajouter("warning", "Question inexistante");
            self::rediriger("question", "afficherListe");
        }
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question->getTypeScrutin() != 'jugement_majoritaire') {
            MessageFlash::ajouter("warning", "Il ne s'agit pas du bon type de vote");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas participer au vote");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        if((new PropositionRepository())->recupererParClePrimaire([$idProposition]) == null) {
            MessageFlash::ajouter("warning", "Proposition inexistante");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['vote']) || $_REQUEST['vote'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas attribué de mention");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation", ['idProposition' => $idProposition]);
        }
        $mention = (new MentionRepository())->recupererIdMention($idQuestion, $_REQUEST['vote']);
        if (is_null($mention)) {
            MessageFlash::ajouter("warning", "Vote inconnu");
            self::rediriger("voteMajoritaire", "afficherFormulaireCreation");
        }
        $vote = (new VoteMajoritaireRepository())->recupererParClePrimaire([$idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        $mention = (new MentionRepository())->recupererIdMention($idQuestion, $_REQUEST['vote']);
        $vote->setIdMention($mention->getIdMention());
        (new VoteMajoritaireRepository())->mettreAJour($vote);
        MessageFlash::ajouter("success", "Vote modifié");
        self::rediriger("proposition", "afficherListeParQuestion",['idQuestion'=>$idQuestion]);
    }

}