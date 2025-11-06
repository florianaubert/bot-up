<?php

namespace App\Vote\Controleur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\ReponseRepository;
use App\Vote\Modele\Repository\SectionRepository;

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
        if(isset($_REQUEST['idQuestion'])){
            $idQuestion = $_REQUEST['idQuestion'];
            $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
            if($question != null) {
                $propositions = new PropositionRepository()->recupererParIdQuestion($idQuestion);
                self::afficherVue('vueGenerale.php', [
                    'titre' => "Liste des propositions pour la question $idQuestion",
                    'propositions' => $propositions,
                    'cheminCorpsVue' => 'proposition/listeParQuestion.php',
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

    public static function afficherDetail() : void {
        if(isset($_REQUEST['id'])) {
            $proposition = new PropositionRepository()->recupererParClePrimaire([$_REQUEST['id']]);
            if ($proposition == null) {
                MessageFlash::ajouter("warning", "La proposition n'existe pas");
                self::rediriger("proposition", "afficherListeParQuestion");
            } else {
                $listeReponses = new ReponseRepository()->recupererParIdProposition($_REQUEST['id']);
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Détail d\'une Proposition',
                    'cheminCorpsVue' => 'proposition/detail.php',
                    'proposition' => $proposition,
                    'listeReponses' => $listeReponses
                ]);
            }
        }
        else {
            //ReponseMalo
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("proposition", "afficherListeParQuestion");
        }
    }

    public static function afficherFormulaireCreation() : void {
        if(isset($_REQUEST['idQuestion'])){
            $idQuestion = $_REQUEST['idQuestion'];
            $question = new QuestionRepository()->recupererParClePrimaire([$idQuestion]);
            $listeSections = new SectionRepository()->recupererParQuestion($idQuestion);

            if($question != null) {
                self::afficherVue('/../vue/vueGenerale.php',
                    ["cheminCorpsVue" => "/proposition/formulaireCreation.php",
                        'titre' => 'Formulaire de création d\'une proposition',
                        "idQuestion" => $idQuestion,
                        "listeSections" => $listeSections
                    ]);
            }
            else {
                //ReponseMalo
                MessageFlash::ajouter("warning", "La question n'existe pas");
                self::rediriger("proposition", "afficherListeParQuestion",["idQuestion" => $idQuestion]);
            }
        }
        else {
            //ReponseMalo
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("proposition", "afficherListeParQuestion",["idQuestion" => $idQuestion]);
        }
    }

    public static function creerDepuisFormulaire() : void {
        if (!isset($_REQUEST['idQuestion'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        if (!isset($_REQUEST['reponse']) || !is_array($_REQUEST['reponse'])) {
            MessageFlash::ajouter("warning", "Vous devez remplir toutes les réponses aux sections");
            self::rediriger("proposition", "afficherFormulaireCreation");
        }

        $proposition = new Proposition(null, $idQuestion);
        $retour = (new PropositionRepository())->ajouter($proposition);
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
                (new ReponseRepository())->ajouter($reponse);
            }
        }


        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);
        //ReponseMalo
        MessageFlash::ajouter("success", "La proposition a bien été créé");
        self::rediriger("proposition", "afficherListeParQuestion",['id'=>$_REQUEST["idQuestion"]]);
    }

    public static function supprimer(){
        if(isset($_REQUEST['id'])) {
            $proposition = new PropositionRepository()->recupererParClePrimaire([$_REQUEST['id']]);
            if($proposition != null) {
                new PropositionRepository()->supprimerParLogin([$_REQUEST['id']]);
                //ReponseMalo
                MessageFlash::ajouter("success", "La proposition a bien été supprimé");
                self::rediriger("proposition", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["idProposition"]]);
            }
            else {
                //ReponseMalo
                MessageFlash::ajouter("warning", "La proposition n'existe pas");
                self::rediriger("proposition", "afficherDetail",['id'=>$_REQUEST["idProposition"]]);
            }
        }
        else {
            //ReponseMalo
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("proposition", "afficherDetail",['id'=>$_REQUEST["idProposition"]]);
        }
    }

    public static function afficherFormulaireMiseAJour() {
        if (!isset($_REQUEST['id'])) {
            //ReponseMalo
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("proposition", "afficherDetail",['id'=>$_REQUEST["idProposition"]]);
        }

        $proposition = (new PropositionRepository())->recupererParClePrimaire([$_REQUEST['id']]);
        if ($proposition === null) {
            //ReponseMalo
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("proposition", "afficherDetail",['id'=>$_REQUEST["idProposition"]]);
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
        if (!isset($_REQUEST['idProposition'])) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            self::rediriger("proposition", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["idProposition"]]);
        }
        if (!isset($_REQUEST['idQuestion'])) {
            //ReponseMalo
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("proposition", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["idProposition"]]);
        }

        $idProposition = $_REQUEST['idProposition'];
        $idQuestion = $_REQUEST['idQuestion'];
        $propositionRepo = new PropositionRepository();
        $proposition = $propositionRepo->recupererParClePrimaireEtIdQuestion($idProposition, $idQuestion);
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            self::rediriger("proposition", "afficherFormulaireMiseAJour");
        }

        $proposition = new Proposition($idProposition, $idQuestion);
        $propositionRepo->mettreAjour($proposition);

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

        $propositions = $propositionRepo->recupererParIdQuestion($idQuestion);
        self::afficherVue('vueGenerale.php', [
            'titre' => "Liste des Propositions pour la question $idQuestion",
            'propositions' => $propositions,
            'idQuestion' => $idQuestion,
            'cheminCorpsVue' => 'proposition/propositionMiseAJour.php'
        ]);
        //ReponseMalo
        MessageFlash::ajouter("success", "La proposition a bien été modifié");
        self::rediriger("proposition", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["idProposition"]]);
    }


}

?>