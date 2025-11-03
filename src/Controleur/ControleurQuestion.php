<?php
namespace App\Vote\Controleur;

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\SectionRepository;
use DateTime;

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
            $question = new QuestionRepository()->recupererParClePrimaire([$id]);
            $sections = new SectionRepository()->recupererParQuestion($id);
            if ($question != null) {
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Détail d\'une Question',
                    'cheminCorpsVue' => 'question/detail.php',
                    'question' => $question,
                    'sections'  => $sections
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
        if (!isset($_GET['titre']) || $_GET['titre'] == null) {
            self::afficherErreur("Vous n'avez pas saisi de titre");
            return;
        }

        if (strtotime($_GET['datePropositionDebut']) < time()) {
            self::afficherErreur("La date de début de proposition ne peut pas être antérieure à la date actuelle");
            return;
        }
        if (strtotime($_GET['datePropositionDebut']) >= strtotime($_GET['datePropositionFin'])) {
            self::afficherErreur("La date de début de proposition doit être avant la date de fin");
            return;
        }
        if (strtotime($_GET['dateVoteDebut']) >= strtotime($_GET['dateVoteFin'])) {
            self::afficherErreur("La date de début de vote doit être avant la date de fin");
            return;
        }
        if (strtotime($_GET['datePropositionFin']) >= strtotime($_GET['dateVoteDebut'])) {
            self::afficherErreur("La phase de proposition doit être avant la phase de vote");
            return;
        }

        $question = new Question(null,$_GET['titre'], $_GET['commentaire'], new DateTime($_GET['datePropositionDebut']), new DateTime($_GET['datePropositionFin']), new DateTime($_GET['dateVoteDebut']), new DateTime($_GET['dateVoteFin']));
        $retour = new QuestionRepository()->ajouter($question);

        if (!$retour) {
            self::afficherErreur('Question non créée');
        }

        if (
            isset($_GET['section']) && is_array($_GET['section']) &&
            isset($_GET['commentaireSection']) && is_array($_GET['commentaireSection'])
        ) {
            $idQuestion = $question->getId();
            foreach ($_GET['section'] as $i => $titreSection) {
                $commentaire = $_GET['commentaireSection'][$i] ?? null;
                if (!empty($titreSection)) {
                    $section = new Section(
                        null,
                        $idQuestion,
                        $titreSection,
                        $commentaire
                    );
                    new SectionRepository()->ajouter($section);
                }
            }
        }

        $questions = new QuestionRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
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
        if(!isset($_GET['id']) || $_GET['id'] == null) {
            self::afficherErreur("Vous n'avez pas saisi d'id");
        }
        else {
            $id = $_GET['id'];
            $question = new QuestionRepository()->recupererParClePrimaire([$id]);
            if($question != null) {
                new QuestionRepository()->supprimerParLogin([$id]);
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
        $question =  new QuestionRepository()->recupererParClePrimaire([$_GET['id']]);
        $sections = new SectionRepository()->recupererParQuestion($_GET['id']);
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Formulaire Modification',
            'question' => $question,
            'sections' => $sections,
            'cheminCorpsVue' => 'question/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour(){
        if (strtotime($_GET['datePropositionDebut']) < time()) {
            self::afficherErreur("La date de début de proposition ne peut pas être antérieure à la date actuelle");
            return;
        }
        if (strtotime($_GET['datePropositionDebut']) >= strtotime($_GET['datePropositionFin'])) {
            self::afficherErreur("La date de début de proposition doit être avant la date de fin");
            return;
        }
        if (strtotime($_GET['dateVoteDebut']) >= strtotime($_GET['dateVoteFin'])) {
            self::afficherErreur("La date de début de vote doit être avant la date de fin");
            return;
        }
        if (strtotime($_GET['datePropositionFin']) >= strtotime($_GET['dateVoteDebut'])) {
            self::afficherErreur("La phase de proposition doit être avant la phase de vote");
            return;
        }

        $attributs = new QuestionRepository()->recupererParClePrimaire([$_GET['id']]);
        $question = new Question($_GET['id'],$attributs->getTitre(), $_GET['commentaire'], new DateTime($_GET['datePropositionDebut']), new DateTime($_GET['datePropositionFin']), new DateTime($_GET['dateVoteDebut']), new DateTime($_GET['dateVoteFin']));
        new QuestionRepository()->mettreAJour($question);

        if (
            isset($_GET['titreSection']) && is_array($_GET['titreSection']) &&
            isset($_GET['commentaireSection']) && is_array($_GET['commentaireSection'])
        ) {
            $sectionRepo = new SectionRepository();

            foreach ($_GET['titreSection'] as $i => $titreSection) {
                $commentaireSection = $_GET['commentaireSection'][$i] ?? null;
                $idSection = $_GET['sectionId'][$i] ?? null;

                if (!empty($titreSection)) {
                    $section = new Section(
                        $idSection,
                        $question->getId(),
                        $titreSection,
                        $commentaireSection
                    );
                    $sectionRepo->mettreAJour($section);
                }
            }
        }


        $questions = new QuestionRepository()->recuperer();
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Liste des questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/questionMisAJour.php'
        ]);
    }

}
?>
