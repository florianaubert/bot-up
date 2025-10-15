<?php
namespace App\Vote\Controleur;

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\QuestionRepository;

class ControleurQuestion {

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres ); // Crée des variables à partir du tableau $parametres
        require __DIR__."/../vue/$cheminVue"; // Charge la vue
    }

    // Déclaration de type de retour void : la fonction ne retourne pas de valeur
    public static function afficherListe() : void {
        $questions = new QuestionRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php'
        ]);
    }

    public static function afficherDetail() : void {
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $question = new QuestionRepository()->recupererParClePrimaire($id);
            if ($question != null) {
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Détail d\'une Question',
                    'cheminCorpsVue' => 'question/detail.php',
                    'question' => $question
                ]);
            } else {
                self::afficherErreur("La question n'existe pas");
            }
        }
        else {
            self::afficherErreur("Vous n'avez pas choisi de question");
        }
    }

    public static function afficherFormulaireCreation() : void {
        self::afficherVue('vueGenerale.php', ['titre' => 'Formulaire de création d\'une question', 'cheminCorpsVue' => 'question/formulaireCreation.php']);
    }

    public static function creerDepuisFormulaire() : void {
        if(isset($_GET['titre']) && $_GET['titre'] != null) {
            $titre = $_GET['titre'];
                if(isset($_GET['plan']) && $_GET['plan'] != null) {
                    $plan = $_GET['plan'];
                        $question = new Question(null,$_GET['titre'],$_GET['plan'], $_GET['commentaire']);
                        $retour = new QuestionRepository()->ajouter($question);
                        $questions = new QuestionRepository()->recuperer();
                        if ($retour) {
                            self::afficherVue('vueGenerale.php', [
                                'titre' => 'Liste des Questions',
                                'questions' => $questions,
                                'cheminCorpsVue' => 'question/questionCree.php'
                            ]);
                        } else {
                            self::afficherErreur('Question non créée');
                        }
                }
                else {
                    self::afficherErreur("Vous n'avez pas saisi de plan");
                }
            }
        else {
            self::afficherErreur("Vous n'avez pas saisi de titre");
        }
    }

    public static function afficherErreur(string $messageErreur = ""){
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Erreur',
            'message' => $messageErreur,
            'cheminCorpsVue' => 'question/erreur.php'
        ]);
    }

    public static function supprimer(){
        if(!isset($_GET['id']) || $_GET['id'] == null) {
            self::afficherErreur("Vous n'avez pas saisi d'id");
        }
        else {
            $id = $_GET['id'];
            $question = new QuestionRepository()->recupererParClePrimaire($id);
            if($question != null) {
                new QuestionRepository()->supprimerParLogin($id);
                $questions = new QuestionRepository()->recuperer();
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Liste des Questions',
                    'questions' => $questions,
                    'cheminCorpsVue' => 'question/questionSupprime.php'
                ]);
            }
            else {
                self::afficherErreur("L'id ne correspond à aucune question");
            }
        }
    }

    public static function afficherFormulaireMiseAJour(){
        $question =  new QuestionRepository()->recupererParClePrimaire($_GET['id']);
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Formulaire Modification',
            'question' => $question,
            'cheminCorpsVue' => 'question/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour(){
        $attributs = new QuestionRepository()->recupererParClePrimaire($_GET['id']);
        $question = new Question($_GET['id'],$attributs->getTitre(),$attributs->getPlan(), $_GET['commentaire']);
        new QuestionRepository()->mettreAJour($question);

        $questions = new QuestionRepository()->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/questionMisAJour.php'
        ]);
    }

}
?>
