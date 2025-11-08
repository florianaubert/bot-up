<?php
namespace App\Vote\Controleur;

use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use App\Vote\Modele\Repository\MentionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\SectionRepository;
use DateTime;

class ControleurQuestion extends ControleurGenerique {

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
        if(isset($_REQUEST['id'])) {
            $id = $_REQUEST['id'];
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
                MessageFlash::ajouter("danger", "La question n'existe pas");
                self::rediriger("question", "afficherListe");
            }
        }
        else {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function afficherFormulaireCreation() : void {
        self::afficherVue('vueGenerale.php', ['titre' => 'Formulaire de création d\'une question', 'cheminCorpsVue' => 'question/formulaireCreation.php']);
    }

    public static function creerDepuisFormulaire() : void {
        if (!isset($_REQUEST['titre']) || $_REQUEST['titre'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi de titre");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (!isset($_REQUEST['typeScrutin']) || $_REQUEST['typeScrutin'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi de type scrutin");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (strtotime($_REQUEST['datePropositionDebut']) < time()) {
            MessageFlash::ajouter("warning", "La date de début de proposition ne peut pas être antérieure à la date actuelle");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (strtotime($_REQUEST['datePropositionDebut']) >= strtotime($_REQUEST['datePropositionFin'])) {
            MessageFlash::ajouter("warning", "La date de début de proposition doit être avant la date de fin");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (strtotime($_REQUEST['dateVoteDebut']) >= strtotime($_REQUEST['dateVoteFin'])) {
            MessageFlash::ajouter("warning", "La date de début de vote doit être avant la date de fin");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (strtotime($_REQUEST['datePropositionFin']) >= strtotime($_REQUEST['dateVoteDebut'])) {
            MessageFlash::ajouter("warning", "La phase de proposition doit être avant la phase de vote");
            self::rediriger("question", "afficherFormulaireCreation");
        }

        $question = new Question(null,$_REQUEST['titre'], $_REQUEST['commentaire'], new DateTime($_REQUEST['datePropositionDebut']), new DateTime($_REQUEST['datePropositionFin']), new DateTime($_REQUEST['dateVoteDebut']), new DateTime($_REQUEST['dateVoteFin']), $_REQUEST['typeScrutin'], $_REQUEST['afficherClassement']);
        $retour = new QuestionRepository()->ajouter($question);

        if (!$retour) {
            MessageFlash::ajouter("warning", "Question non créée");
            self::rediriger("question", "afficherFormulaireCreation");
        }

        if (
            isset($_REQUEST['section']) && is_array($_REQUEST['section']) &&
            isset($_REQUEST['commentaireSection']) && is_array($_REQUEST['commentaireSection'])
        ) {
            $idQuestion = $question->getId();
            foreach ($_REQUEST['section'] as $i => $titreSection) {
                $commentaire = $_REQUEST['commentaireSection'][$i] ?? null;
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

        if (
            $question->getTypeScrutin() === 'jugement_majoritaire' &&
            isset($_REQUEST['mention']) && is_array($_REQUEST['mention'])
        ) {
            $idQuestion = $question->getId();
            foreach ($_REQUEST['mention'] as $ordre => $nomMention) {
                $nomMention = trim($nomMention);
                if (!empty($nomMention)) {
                    $mention = new Mention(null, $nomMention, $idQuestion,$ordre + 1
                    );
                    new MentionRepository()->ajouter($mention);
                }
            }
        }

        MessageFlash::ajouter("success", "Question créée");
        self::rediriger("question", "afficherListe");
    }

    public static function supprimer(){
        if(!isset($_REQUEST['id']) || $_REQUEST['id'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi d'id");
            self::rediriger("question", "afficherListe");
        }
        else {
            $id = $_REQUEST['id'];
            $question = new QuestionRepository()->recupererParClePrimaire([$id]);
            if($question != null) {
                new MentionRepository()->supprimerParQuestion($id);
                new QuestionRepository()->supprimerParLogin([$id]);
                MessageFlash::ajouter("success", "Question supprimée");
                self::rediriger("question", "afficherListe");
            }
            else {
                MessageFlash::ajouter("warning", "L'id ne correspond à aucune question");
                self::rediriger("question", "afficherListe");
            }
        }
    }

    public static function afficherFormulaireMiseAJour(){
        $question =  new QuestionRepository()->recupererParClePrimaire([$_REQUEST['id']]);
        $sections = new SectionRepository()->recupererParQuestion($_REQUEST['id']);
        self::afficherVue('vueGenerale.php',[
            'titre' => 'Formulaire Modification',
            'question' => $question,
            'sections' => $sections,
            'cheminCorpsVue' => 'question/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour(){
        if (strtotime($_REQUEST['datePropositionDebut']) < time()) {
            MessageFlash::ajouter("warning", "La date de début de proposition ne peut pas être antérieure à la date actuelle");
            self::rediriger("question", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["id"]]);
        }
        if (strtotime($_REQUEST['datePropositionDebut']) >= strtotime($_REQUEST['datePropositionFin'])) {
            MessageFlash::ajouter("warning", "La date de début de proposition doit être avant la date de fin");
            self::rediriger("question", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["id"]]);
        }
        if (strtotime($_REQUEST['dateVoteDebut']) >= strtotime($_REQUEST['dateVoteFin'])) {
            MessageFlash::ajouter("warning", "La date de début de vote doit être avant la date de fin");
            self::rediriger("question", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["id"]]);
        }
        if (strtotime($_REQUEST['datePropositionFin']) >= strtotime($_REQUEST['dateVoteDebut'])) {
            MessageFlash::ajouter("warning", "La phase de proposition doit être avant la phase de vote");
            self::rediriger("question", "afficherFormulaireMiseAJour",['id'=>$_REQUEST["id"]]);
        }

        $attributs = new QuestionRepository()->recupererParClePrimaire([$_REQUEST['id']]);
        $question = new Question($_REQUEST['id'],$attributs->getTitre(), $_REQUEST['commentaire'], new DateTime($_REQUEST['datePropositionDebut']), new DateTime($_REQUEST['datePropositionFin']), new DateTime($_REQUEST['dateVoteDebut']), new DateTime($_REQUEST['dateVoteFin']), $_REQUEST['typeScrutin'], $_REQUEST['afficherClassement']);
        new QuestionRepository()->mettreAJour($question);

        if (
            isset($_REQUEST['titreSection']) && is_array($_REQUEST['titreSection']) &&
            isset($_REQUEST['commentaireSection']) && is_array($_REQUEST['commentaireSection'])
        ) {
            $sectionRepo = new SectionRepository();

            foreach ($_REQUEST['titreSection'] as $i => $titreSection) {
                $commentaireSection = $_REQUEST['commentaireSection'][$i] ?? null;
                $idSection = $_REQUEST['sectionId'][$i] ?? null;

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

        MessageFlash::ajouter("success", "Question modifiée");
        self::rediriger("question", "afficherListe");
    }

}
?>
