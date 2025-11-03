<?php

namespace App\Vote\Controleur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Reponse;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\ReponseRepository;
use App\Vote\Modele\Repository\SectionRepository;

class ControleurProposition {

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres ); // Crée des variables à partir du tableau $parametres
        require __DIR__."/../vue/$cheminVue"; // Charge la vue
    }

    public static function afficherListe() : void {
        $propositions = new PropositionRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des propositions',
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/liste.php'
        ]);
    }

    public static function afficherListeParQuestion() : void {
        if(isset($_GET['idQuestion'])){
            $idQuestion = $_GET['idQuestion'];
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
                self::afficherErreur("La question n'existe pas");
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de question");
        }
    }

    public static function afficherDetail() : void {
        if(isset($_GET['id'])) {
            $proposition = new PropositionRepository()->recupererParClePrimaire([$_GET['id']]);
            if ($proposition == null) {
                self::afficherErreur("La proposition n'existe pas");
            } else {
                $listeReponses = new ReponseRepository()->recupererParIdProposition($_GET['id']);
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Détail d\'une Proposition',
                    'cheminCorpsVue' => 'proposition/detail.php',
                    'proposition' => $proposition,
                    'listeReponses' => $listeReponses
                ]);
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de proposition");
        }
    }

    public static function afficherFormulaireCreation() : void {
        if(isset($_GET['idQuestion'])){
            $idQuestion = $_GET['idQuestion'];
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
                self::afficherErreur("La question n'existe pas");
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de question");
        }
    }

    public static function creerDepuisFormulaire() : void {
        if (!isset($_GET['idQuestion'])) {
            self::afficherErreur("Vous n'avez pas choisi de question");
            return;
        }

        $idQuestion = $_GET['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if ($question === null) {
            self::afficherErreur("La question n'existe pas");
            return;
        }

        if (!isset($_GET['reponse']) || !is_array($_GET['reponse'])) {
            self::afficherErreur("Vous devez remplir toutes les réponses aux sections.");
            return;
        }

        $proposition = new Proposition(null, $idQuestion);
        $retour = (new PropositionRepository())->ajouter($proposition);
        if (!$retour) {
            self::afficherErreur('Proposition non créee');
            return;
        }

        $idPropositionCree = $proposition->getId();
        foreach ($_GET['reponse'] as $i => $texteReponse) {
            if (!isset($_GET['idSection'][$i])) continue;
            $idSection = $_GET['idSection'][$i];
            if (trim($texteReponse) !== '') {
                $reponse = new Reponse($idSection, $idPropositionCree, $texteReponse);
                (new ReponseRepository())->ajouter($reponse);
            }
        }


        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);
        self::afficherVue('vueGenerale.php', [
            'titre' => "Liste des Propositions pour la question $idQuestion",
            'propositions' => $propositions,
            'cheminCorpsVue' => 'proposition/propositionCree.php',
            'idQuestion' => $idQuestion,
        ]);
    }


    public static function afficherErreur(string $messageErreur = ""){
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Erreur',
            'message' => $messageErreur,
            'cheminCorpsVue' => 'proposition/erreur.php'
        ]);
    }

    public static function supprimer(){
        if(isset($_GET['id'])) {
            $proposition = new PropositionRepository()->recupererParClePrimaire([$_GET['id']]);
            if($proposition != null) {
                new PropositionRepository()->supprimerParLogin([$_GET['id']]);
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Suppression Proposition',
                    'cheminCorpsVue' => 'proposition/propositionSupprime.php'
                ]);
            }
            else {
                self::afficherErreur("La proposition n'existe pas");
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de proposition");
        }
    }

    public static function afficherFormulaireMiseAJour() {
        if (!isset($_GET['id'])) {
            self::afficherErreur("Vous n'avez pas choisi de proposition");
            return;
        }

        $proposition = (new PropositionRepository())->recupererParClePrimaire([$_GET['id']]);
        if ($proposition === null) {
            self::afficherErreur("La proposition n'existe pas");
            return;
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
        if (!isset($_GET['idProposition'])) {
            self::afficherErreur("Vous n'avez pas choisi de proposition");
            return;
        }
        if (!isset($_GET['idQuestion'])) {
            self::afficherErreur("Vous n'avez pas choisi de question");
            return;
        }

        $idProposition = $_GET['idProposition'];
        $idQuestion = $_GET['idQuestion'];
        $propositionRepo = new PropositionRepository();
        $proposition = $propositionRepo->recupererParClePrimaireEtIdQuestion($idProposition, $idQuestion);
        if ($proposition === null) {
            self::afficherErreur("La proposition n'existe pas");
            return;
        }

        $proposition = new Proposition($idProposition, $idQuestion);
        $propositionRepo->mettreAjour($proposition);

        if (isset($_GET['reponse']) && is_array($_GET['reponse'])) {
            $reponseRepo = new ReponseRepository();
            foreach ($_GET['reponse'] as $index => $nouveauTexte) {
                $idSection = $_GET['idSection'][$index];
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
    }


}

?>