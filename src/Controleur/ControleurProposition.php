<?php

namespace App\Vote\Controleur;
use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\ReponseRepository;
use App\Vote\Modele\Repository\SectionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;

class ControleurProposition extends ControleurGenerique {

    public static function afficherListe() : void {
        $propositions = new PropositionRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des propositions',
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/liste.php'
        ]);
    }

    public static function afficherListeParQuestion() : void {
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        $propositions = new PropositionRepository()->recupererParIdQuestion($idQuestion);
        $titreQuestion = $question->getTitre();
        self::afficherVue('vueGenerale.php', [
            'titre' => "Liste des propositions pour la question : $titreQuestion ?",
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/listeParQuestion.php',
            'idQuestion' => $idQuestion,
        ]);

    }

    public static function afficherDetail() : void {
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = new PropositionRepository()->recupererParClePrimaire([$idProposition]);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        $listeReponses = new ReponseRepository()->recupererParIdProposition($idProposition);
        $titreQuestion = new QuestionRepository()->recupererParClePrimaire([$proposition->getIdQuestion()])->getTitre();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Détail d\'une Proposition',
            'cheminCorpsVue' => 'proposition/detail.php',
            'titreQuestion' => $titreQuestion,
            'proposition' => $proposition,
            'listeReponses' => $listeReponses
        ]);
    }

    public static function afficherFormulaireCreation() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == ""){
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
        $listeSections = new SectionRepository()->recupererParQuestion($idQuestion);

        if($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas répondre à cette question.");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        self::afficherVue('vueGenerale.php',
            ["cheminCorpsVue" => "proposition/formulaireCreation.php",
                'titre' => 'Formulaire de création d\'une proposition',
                "idQuestion" => $idQuestion,
                "listeSections" => $listeSections
            ]);
    }

    public static function creerDepuisFormulaire() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }

        $idQuestion = $_REQUEST['idQuestion'];
        $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
        if ($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if(!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estParticipant($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas répondre à cette question.");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['reponse']) || !is_array($_REQUEST['reponse'])) {
            MessageFlash::ajouter("warning", "Vous devez remplir toutes les réponses aux sections");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        $proposition = new Proposition(null, $idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $retour = new PropositionRepository()->ajouter($proposition);
        if (!$retour) {
            MessageFlash::ajouter("warning", "Proposition non créée");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        $idPropositionCree = $proposition->getId();
        foreach ($_REQUEST['reponse'] as $i => $texteReponse) {
            if (!isset($_REQUEST['idSection'][$i])) continue;
            $idSection = $_REQUEST['idSection'][$i];
            if (trim($texteReponse) !== '') {
                $reponse = new Reponse($idSection, $idPropositionCree, $texteReponse);
                new ReponseRepository()->ajouter($reponse);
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
        $proposition = new PropositionRepository()->recupererParClePrimaire([$idProposition]);
        if($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        new PropositionRepository()->supprimerParLogin([$idProposition]);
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
        $proposition = new PropositionRepository()->recupererParClePrimaire([$idProposition]);
        if ($proposition === null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        $listeReponses = new ReponseRepository()->recupererParIdProposition($proposition->getId());
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Formulaire de modification d\'une proposition',
            'proposition' => $proposition,
            'listeReponses' => $listeReponses,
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
        $proposition = new PropositionRepository()->recupererParClePrimaire([$idProposition]);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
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
}

?>