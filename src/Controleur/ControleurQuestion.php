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
        //appel au modèle pour gérer la BD
        //require ('../vue/utilisateur/liste.php');  //"redirige" vers la vue
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php'
        ]);
    }

    public static function afficherDetail() : void {
        $question = QuestionRepository::recupererQuestionParLogin($_GET['login']);
        if ($question==null){
            //require ('../vue/question/erreur.php');
            self::afficherVue('question/erreur.php');
        } else {
            //appel au modèle pour gérer la BD
            //require ('../vue/question/detail.php');  //"redirige" vers la vue
            self::afficherVue('question/detail.php', ['question' => $question]);
        }
    }

    public static function afficherFormulaireCreation() : void {
        self::afficherVue('question/formulaireCreation.php');
    }

    public static function creerDepuisFormulaire() : void {
        $question = new Question($_GET['idQuestion'],$_GET['titre'],$_GET['plan']);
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
/*
    public static function supprimer(){
        UtilisateurRepository::supprimerParLogin($_GET['login']);
        $utilisateurs = (new UtilisateurRepository())->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des utilisateurs',
            'utilisateurs' => $utilisateurs,
            'login' => $_GET['login'],
            'cheminCorpsVue' => 'utilisateur/utilisateurSupprime.php'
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
    }*/

}
?>
