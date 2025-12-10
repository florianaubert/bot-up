<?php

namespace App\Vote\Controleur;
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\ReponseRepository;
use App\Vote\Modele\Repository\SectionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\Repository\VoteMajoritaireRepository;
use DateTime;

class ControleurProposition extends ControleurGenerique {

    public static function afficherListeParQuestion() : void {
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::questionExiste($question);
        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);
        $titreQuestion = $question->getTitre();
        $utilisateurConnecte = (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        $estTypeJugementMajoritaire = (new QuestionRepository())->recupererParClePrimaire([$idQuestion])->getTypeScrutin() == 'jugement_majoritaire';
        $estParticipant = ConnexionUtilisateur::estParticipant($idQuestion);
        $peutVoterParProposition = [];
        $peutModifierVoteParProposition = [];
        foreach ($propositions as $proposition) {
            $idProposition = $proposition->getIdProposition();
            $peutVoterParProposition[$idProposition] =
                ConnexionUtilisateur::estConnecte()
                && $estParticipant
                && !(new VoteMajoritaireRepository())->aVote($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte())
                && $estTypeJugementMajoritaire;
            $peutModifierVoteParProposition[$idProposition] = ConnexionUtilisateur::estConnecte()
                && $estParticipant
                && $estTypeJugementMajoritaire
                && (new VoteMajoritaireRepository())->aVote($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "null"],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => "Liste par question",
            'sousTitre' => "Liste des propositions pour la question : $titreQuestion ?",
            'propositions' => $propositions,
            'idQuestion' => $idQuestion,
            'question' => $question,
            'utilisateurConnecte' => $utilisateurConnecte,
            'peutVoterParProposition' => $peutVoterParProposition,
            'peutModifierVoteParProposition' => $peutModifierVoteParProposition,
            'breadcrumbs' => $breadcrumbs,
            'cheminCorpsVue' => 'proposition/listeParQuestion.php',
        ]);

    }

    public static function afficherDetail() : void {
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        $listeReponses = (new ReponseRepository())->recupererParIdProposition($idProposition);
        $listeTextesReponses = [];
        for($i = 0; $i < sizeof($listeReponses); $i++) {
            $listeTextesReponses[$i] = $listeReponses[$i]->getTexteReponse();
        }
        $Question = (new QuestionRepository())->recupererParClePrimaire([$proposition->getIdQuestion()]);
        $idQuestion = $Question->getIdQuestion();
        $titreQuestion = $Question->getTitre();
        $listeSections = ((new SectionRepository())->recupererParQuestion($idQuestion));
        $listeTextesSections = [];
        $listeCommentairesSections = [];
        for($i = 0; $i < sizeof($listeSections); $i++) {
            $listeTextesSections[$i] = $listeSections[$i]->getTitreSection();
            $listeCommentairesSections[$i] = $listeSections[$i]->getCommentaireSection();
        }

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Détail Proposition", 'url' => "null"],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => "Détail d'une Proposition",
            'cheminCorpsVue' => 'proposition/detail.php',
            'titreQuestion' => $titreQuestion,
            'titreProposition' => $proposition->getTitreProposition(),
            'breadcrumbs' => $breadcrumbs,
            'listeTextesReponses' => $listeTextesReponses,
            'listeTextesSections' => $listeTextesSections,
            'listeCommentairesSections' => $listeCommentairesSections
        ]);
    }

    public static function afficherFormulaireCreation() : void {
        self::verifierConnexion();
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::questionExiste($question);
        if(!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas répondre à cette question.");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        $listeSections = (new SectionRepository())->recupererParQuestion($idQuestion);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Création Proposition", 'url' => "null"],
        ];

        self::afficherVue('vueGenerale.php',
            ["cheminCorpsVue" => "proposition/formulaireCreation.php",
                'titre' => 'Formulaire de création d\'une proposition',
                "question" => $question,
                'breadcrumbs' => $breadcrumbs,
                "listeSections" => $listeSections
            ]);
    }

    public static function creerDepuisFormulaire() : void {
        self::verifierConnexion();
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::questionExiste($question);
        if(!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas répondre à cette question.");
            self::rediriger("question", "afficherListe",['idQuestion'=>$_REQUEST["idQuestion"]]);
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe",['idQuestion'=>$_REQUEST["idQuestion"]]);
        }
        if (!isset($_REQUEST['reponse']) || !is_array($_REQUEST['reponse'])) {
            MessageFlash::ajouter("warning", "Vous devez remplir toutes les réponses aux sections");
            self::rediriger("proposition", "afficherFormulaireCreation",['idQuestion'=>$_REQUEST["idQuestion"]]);
        }
        $now = new DateTime();
        if ($question->getDatePropositionDebut() > $now && $question->getDatePropositionFin() < $now) {
            MessageFlash::ajouter("warning", "Vous ne pouvez créer une proposition uniquement durant la phase d'écriture");
            self::rediriger("proposition", "afficherFormulaireCreation",['idQuestion'=>$_REQUEST["idQuestion"]]);
        }
        $proposition = new Proposition(null, $idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte(), $_REQUEST['titreProposition']);
        $retour = (new PropositionRepository())->ajouter($proposition);
        if (!$retour) {
            MessageFlash::ajouter("warning", "Proposition non créée");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        $idPropositionCree = $proposition->getIdProposition();
        foreach ($_REQUEST['reponse'] as $i => $texteReponse) {
            if (!isset($_REQUEST['idSection'][$i])) continue;
            $idSection = $_REQUEST['idSection'][$i];
            if (trim($texteReponse) !== '') {
                $reponse = new Reponse($idSection, $idPropositionCree, $texteReponse);
                (new ReponseRepository())->ajouter($reponse);
            }
        }
        MessageFlash::ajouter("success", "La proposition a bien été créé");
        self::rediriger("proposition", "afficherListeParQuestion",['idQuestion'=>$_REQUEST["idQuestion"]]);
    }

    public static function supprimer() : void{
        self::verifierConnexion();
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        (new PropositionRepository())->supprimerParLogin([$idProposition]);
        MessageFlash::ajouter("success", "La proposition a bien été supprimé");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherFormulaireMiseAJour() {
        self::verifierConnexion();
        if (!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $proposition->getIdQuestion();
        $reponses = (new ReponseRepository())->recupererParIdProposition($idProposition);

        $sections=[];
        foreach ($reponses as $reponse) {
            $sections[]=(new SectionRepository())->recupererParClePrimaire([$reponse->getIdSection()]);
        }

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Modification Proposition", 'url' => "null"],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Formulaire de modification d\'une proposition',
            'proposition' => $proposition,
            'reponses' => $reponses,
            'sections' => $sections,
            'breadcrumbs' => $breadcrumbs,
            'cheminCorpsVue' => 'proposition/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour() {
        self::verifierConnexion();
        if (!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        $proposition->setTitreProposition($_REQUEST['titreProposition']);
        (new PropositionRepository())->mettreAJour($proposition);
        if (isset($_REQUEST['reponse']) && is_array($_REQUEST['reponse'])) {
            $reponseRepo = new ReponseRepository();
            foreach ($_REQUEST['reponse'] as $index => $nouveauTexte) {
                $idSection = $_REQUEST['idSection'][$index];
                $reponse = $reponseRepo->recupererParClePrimaire([$idSection, $idProposition]);
                if ($reponse !== null) {
                    $reponse->setTexteReponse($nouveauTexte);
                    $reponseRepo->mettreAJour($reponse);
                }
            }
        }

        MessageFlash::ajouter("success", "La proposition a bien été modifié");
        self::rediriger("proposition", "afficherListeParQuestion",['idQuestion'=>$proposition->getIdQuestion()]);
    }

    public static function verifierIdQuestion(): void
    {
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function questionExiste(?AbstractDataObject $question): void
    {
        if ($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            self::rediriger("question", "afficherListe");
        }
    }
}

?>