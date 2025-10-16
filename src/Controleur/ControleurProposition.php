<?php

namespace App\Vote\Controleur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;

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
            $question = new QuestionRepository()->recupererParClePrimaire($idQuestion);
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
            $proposition = new PropositionRepository()->recupererParClePrimaire($_GET['id']);
            if ($proposition == null) {
                self::afficherErreur("La proposition n'existe pas");
            } else {
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Détail d\'une Proposition',
                    'cheminCorpsVue' => 'proposition/detail.php',
                    'proposition' => $proposition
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
            $question = new QuestionRepository()->recupererParClePrimaire($idQuestion);
            if($question != null) {
                self::afficherVue('/../vue/vueGenerale.php',
                    ["cheminCorpsVue" => "/proposition/formulaireCreation.php",
                        'titre' => 'Formulaire de création d\'une proposition',
                        "idQuestion" => $idQuestion]);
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
        if(isset($_GET['idQuestion'])) {
            $idQuestion = $_GET['idQuestion'];
            $question = new QuestionRepository()->recupererParClePrimaire($idQuestion);
            if($question != null) {
                if(isset($_GET['description']) && $_GET['description'] != null) {
                    $description = $_GET['description'];
                    $proposition = new Proposition(null, $idQuestion, $description);
                    $retour = new PropositionRepository()->ajouter($proposition);
                    $propositions = new PropositionRepository()->recupererParIdQuestion($idQuestion);
                    if ($retour) {
                        self::afficherVue('vueGenerale.php', [
                            'titre' => "Liste des Propositions pour la question $idQuestion",
                            'propositions' => $propositions,
                            'cheminCorpsVue' => 'proposition/propositionCree.php',
                            'idQuestion' => $idQuestion,
                        ]);
                    } else {
                        self::afficherErreur('Proposition non créee');
                    }
                }
                else {
                    self::afficherErreur('Vous n\'avez pas saisi de description');
                }
            }
            else {
                self::afficherErreur('La question n\'existe pas');
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de question");
        }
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
            $proposition = new PropositionRepository()->recupererParClePrimaire($_GET['id']);
            if($proposition != null) {
                new PropositionRepository()->supprimerParLogin($_GET['id']);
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

    public static function afficherFormulaireMiseAJour(){
        if(isset($_GET['id'])) {
            $proposition = new PropositionRepository()->recupererParClePrimaire($_GET['id']);
            if($proposition != null) {
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Formulaire de modification d\'une proposition',
                    'proposition' => $proposition,
                    'cheminCorpsVue' => 'proposition/formulaireMiseAJour.php'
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

    public static function mettreAJour(){
        if(isset($_GET['id'])) {
            if(isset($_GET['idQuestion'])) {
                $id = $_GET['id'];
                $idQuestion = $_GET['idQuestion'];
                $proposition = new PropositionRepository()->recupererParClePrimaireEtIdQuestion($id, $idQuestion);
                if($proposition != null) {
                    if(isset($_GET['description']) && $_GET['description'] != null) {
                        $proposition = new Proposition($id, $idQuestion, $_GET['description']);
                        new PropositionRepository()->mettreAjour($proposition);
                        $propositions = new PropositionRepository()->recupererParIdQuestion($idQuestion);
                        self::afficherVue('vueGenerale.php', [
                            'titre' => "Liste des Propositions pour la question $idQuestion",
                            'propositions' => $propositions,
                            'idQuestion' => $idQuestion,
                            'cheminCorpsVue' => 'proposition/propositionMiseAJour.php'
                        ]);
                    }
                    else {
                        self::afficherErreur("Vous n'avez pas saisi de description");
                    }
                }
                else {
                    self::afficherErreur("La proposition n'existe pas");
                }
            }
            else {
                self::afficherErreur("Vous n'avez pas choisi de question");
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de proposition");
        }
    }

}

?>