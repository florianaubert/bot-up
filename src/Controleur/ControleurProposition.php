<?php

namespace App\Vote\Controleur;
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\ReponseRepository;
use App\Vote\Modele\Repository\SectionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Modele\Repository\VoteMajoritaireRepository;
use App\Vote\Service\Service;
use DateTime;

class ControleurProposition extends ControleurGenerique {

    /**
     * Affiche la liste de toutes les propositions d'une question
     * affiche la liste de toutes les questions si l'id de la question n'est pas dans le query string, est nul
     * ou s'il n'y a pas de question correspondant à cet id
     * @return void
     */
    public static function afficherListeParQuestion() : void {
        ControleurGenerique::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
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

        self::afficherVueGenerale([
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

    /**
     * Affiche la page de détail d'une proposition
     * affiche la liste de toutes les questions si l'id de la proposition n'est pas dans le query string, est nul
     * ou s'il n'y a pas de proposition correspondant à cet id
     * @return void
     */
    public static function afficherDetail() : void {
        ControleurGenerique::verifierIdProposition();
        $idProposition = $_REQUEST['idProposition'];
        /** @var Proposition $proposition */
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        ControleurGenerique::verifierPropositionExiste($proposition);
        $listeReponses = (new ReponseRepository())->recupererParIdProposition($idProposition);
        $listeTextesReponses = [];
        for($i = 0; $i < sizeof($listeReponses); $i++) {
            $listeTextesReponses[$i] = $listeReponses[$i]->getTexteReponse();
        }
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$proposition->getIdQuestion()]);
        $idQuestion = $question->getIdQuestion();
        $titreQuestion = $question->getTitre();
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

        self::afficherVueGenerale([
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

    /**
     * affiche le formulaire de création d'une proposition si l'id de la question pour laquelle on veut créer une
     * proposition est dans le query string et correspond à une question
     * @return void
     */
    public static function afficherFormulaireCreation() : void {
        list($idQuestion, $question) = self::verificationCreationProposition();
        $listeSections = (new SectionRepository())->recupererParQuestion($idQuestion);

        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Création Proposition", 'url' => "null"],
        ];

        self::afficherVueGenerale(["cheminCorpsVue" => "proposition/formulaireCreation.php",
                'titre' => 'Formulaire de création d\'une proposition',
                "question" => $question,
                'breadcrumbs' => $breadcrumbs,
                "listeSections" => $listeSections
            ]);
    }

    /**
     * crée une proposition à partir des informations du query string si elles sont conformes
     * @return void
     */
    public static function creerDepuisFormulaire() : void
    {
        $idQuestion = self::verificationCreationProposition()[0];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if (!Service::presentDansQueryStringEtArray('reponse')) {
            MessageFlash::ajouter("warning", "Vous devez remplir toutes les réponses aux sections");
            self::redirigerVersFormulaireCreationProposition();

            $now = new DateTime();
            if ($question->getDatePropositionDebut() > $now && $question->getDatePropositionFin() < $now) {
                MessageFlash::ajouter("warning", "Vous ne pouvez créer une proposition uniquement durant la phase d'écriture");
                self::rediriger("proposition", "afficherFormulaireCreation", ['idQuestion' => $_REQUEST["idQuestion"]]);
            }
            $proposition = new Proposition(null, $idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte(), $_REQUEST['titreProposition']);
            $retour = (new PropositionRepository())->ajouter($proposition);
            if (!$retour) {
                MessageFlash::ajouter("warning", "Proposition non créée");
                self::redirigerVersFormulaireCreationProposition();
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
            self::redirigerVersListePropositionsParQuestion($idQuestion);
        }
    }

    /**
     * supprime la proposition à partir de l'id passé dans le query string s'il est conforme
     * @return void
     */
    public static function supprimer() : void{
        $idProposition = self::verificationMiseAJourOuSuppressionProposition()[0];
        (new PropositionRepository())->supprimerParLogin([$idProposition]);
        MessageFlash::ajouter("success", "La proposition a bien été supprimé");
        self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
    }

    /**
     * affiche le formulaire de mise à jour d'une proposition à partir des informations du query string si elles sont
     * conformes
     * @return void
     */
    public static function afficherFormulaireMiseAJour() : void {
        list($idProposition, $proposition) = self::verificationMiseAJourOuSuppressionProposition();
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

        self::afficherVueGenerale([
            'titre' => 'Formulaire de modification d\'une proposition',
            'proposition' => $proposition,
            'reponses' => $reponses,
            'sections' => $sections,
            'breadcrumbs' => $breadcrumbs,
            'cheminCorpsVue' => 'proposition/formulaireMiseAJour.php'
        ]);
    }

    /**
     * mets à jour une proposition à partir des informations du query string si elles sont
     * conformes
     * @return void
     */
    public static function mettreAJour() : void {
        list($idProposition, $proposition) = self::verificationMiseAJourOuSuppressionProposition();
        $proposition->setTitreProposition($_REQUEST['titreProposition']);
        (new PropositionRepository())->mettreAJour($proposition);
        if (Service::presentDansQueryStringEtArray('reponse')) {
            $reponseRepo = new ReponseRepository();
            foreach ($_REQUEST['reponse'] as $index => $nouveauTexte) {
                $idSection = $_REQUEST['idSection'][$index];
                /** @var Reponse $reponse */
                $reponse = $reponseRepo->recupererParClePrimaire([$idSection, $idProposition]);
                if ($reponse !== null) {
                    $reponse->setTexteReponse($nouveauTexte);
                    $reponseRepo->mettreAJour($reponse);
                }
            }
        }

        MessageFlash::ajouter("success", "La proposition a bien été modifié");
        self::redirigerVersListePropositionsParQuestion($proposition->getIdQuestion());
    }

    /**
     * retourne un tableau contenant l'id de la question passé dans le quey string et la question qui a cet id dans la
     * BDD
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si l'id de la question n'est pas dans le query string, est nul
     * ou si il n'y a pas de question correspondant à cet id
     * @return array
     */
    public static function verificationCreationProposition(): array
    {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas répondre à cette question.");
            self::redirigerVersVueListeQuestions();
        }
        ControleurGenerique::verifierAdministrateurLogin();
        return array($idQuestion, $question);
    }

    /**
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste des questions si idProposition n'est pas dans le query string ou est nul
     * ou si l'idProposition ne correspond à aucune proposition de la BDD
     * @return array
     */
    public static function verificationMiseAJourOuSuppressionProposition(): array
    {
        ControleurGenerique::verifierConnexionEtIdProposition();
        $idProposition = $_REQUEST['idProposition'];
        /** @var Proposition $proposition */
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        ControleurGenerique::verifierPropositionExiste($proposition);
        self::verifierAuteur($idProposition);
        ControleurGenerique::verifierAdministrateurLogin();
        return array($idProposition, $proposition);
    }

}

?>