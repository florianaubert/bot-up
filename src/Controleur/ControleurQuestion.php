<?php
namespace App\Vote\Controleur;
//require_once __DIR__ . '/../Modele/Utilisateur.php'; // chargement du modèle

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\QuestionRepository;

class ControleurQuestion {

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres ); // Crée des variables à partir du tableau $parametres
        require __DIR__."/../vue/$cheminVue"; // Charge la vue
    }

    // Déclaration de type de retour void : la fonction ne retourne pas de valeur
    public static function afficherListe() : void {
        $questions = (new QuestionRepository())->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php'
        ]);
    }

    public static function afficherDetail() : void {
        $questions = (new QuestionRepository())->recuperer();
        $question = (new QuestionRepository())->recupererParClePrimaire($_GET['id']);
        if ($question==null){
            self::afficherErreur("problème avec la question");
        } else {
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Liste des Questions',
                'questions' => $questions,
                'cheminCorpsVue' => 'question/detail.php',
                'question' => $question
            ]);
        }
    }

    public static function afficherFormulaireCreation() : void {
        self::afficherVue('question/formulaireCreation.php');
    }

    public static function creerDepuisFormulaire() : void {
        $question = new Question($_GET['id'],$_GET['titre'],$_GET['plan']);
        QuestionRepository::ajouter($question);
        $questions = (new QuestionRepository())->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des Questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/questionCree.php'
        ]);
    }

    public static function afficherErreur(string $messageErreur = ""){
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Erreur',
            'message' => $messageErreur,
            'cheminCorpsVue' => 'question/erreur.php'
        ]);
    }

    public static function supprimer(){
        QuestionRepository::supprimerParLogin($_GET['id']);
        $questions = (new QuestionRepository())->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'id' => $_GET['id'],
            'cheminCorpsVue' => 'question/questionSupprime.php'
        ]);
    }

    public static function afficherFormulaireMiseAJour(){
        $utilisateur =  UtilisateurRepository::recupererUtilisateurParLogin($_GET['login']);
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Formulaire Modification',
            'utilisateur' => $utilisateur,
            'cheminCorpsVue' => 'utilisateur/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour(){
        $utilisateur = new Utilisateur($_GET['login'],$_GET['nom'],$_GET['prenom']);
        UtilisateurRepository::mettreAjour($utilisateur);
        $utilisateurs = (new UtilisateurRepository())->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des utilisateurs',
            'utilisateurs' => $utilisateurs,
            'login' => $_GET['login'],
            'cheminCorpsVue' => 'utilisateur/utilisateurMisAJour.php'
        ]);
    }

}
?>
