<?php
namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Modele\Repository\MentionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\SectionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Modele\Repository\VoteAustralienRepository;
use App\Vote\Modele\DataObject\AbstractDataObject;
use DateTime;

class ControleurQuestion extends ControleurGenerique {

    public static function afficherListe() : void {
        $questions = (new QuestionRepository())->recuperer();
        self::lancerListe($questions);
    }

    public static function afficherListeParMotsCles() : void {
        /** @var Question[] $questions */
        //$query = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
        $recherche = $_GET['recherche'];

        if ($recherche === '') {
            self::afficherListe();
        } else {
            $motsCles = explode(' ', $recherche);
            $questionRepository = new QuestionRepository();
            $questions = $questionRepository->recupererParMotsCles($motsCles);
        }
        self::lancerListe($questions);
    }

    public static function lancerListe(array $questions) : void {
        $estOrga = self::estOrgaQuestion($questions);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => null],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des questions',
            'sousTitre' => 'Liste de toutes les questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php',
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'aLoginInconnu' => self::aLoginInconnu(),
            'estOrga' => $estOrga,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public static function afficherListeUtilisateur() : void {
        self::verifierConnexion();
        $questions = (new QuestionRepository())->recupererParLoginOrganisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        if($questions == []) {
            MessageFlash::ajouter("warning", "Vous n'avez pas créé de question.");
            self::rediriger("question", "afficherListe");
        }
        $estOrga = self::estOrgaQuestion($questions);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'null'],
        ];

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Liste des questions d\'un utilisateur',
            'sousTitre' => 'Liste de toutes vos questions',
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php',
            'breadcrumbs' => $breadcrumbs,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'aLoginInconnu' => self::aLoginInconnu(),
            'estOrga' => $estOrga
        ]);
    }

    public static function afficherDetail() : void {
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        $sections = (new SectionRepository())->recupererParQuestion($idQuestion);
        self::verfierQuestionExiste($question);
        $estVoteAustralien = (new QuestionRepository())->recupererParClePrimaire([$idQuestion])->getTypeScrutin() == "vote_australien";
        $aVoteAustralien = ConnexionUtilisateur::estConnecte() && $estVoteAustralien && (new VoteAustralienRepository())->aVotePourQuestion($idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "null"]
        ];
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Détail d\'une Question',
            'cheminCorpsVue' => 'question/detail.php',
            'question' => $question,
            'sections' => $sections,
            'estParticipant' => ConnexionUtilisateur::estParticipant($idQuestion),
            'estVoteAustralien' => $estVoteAustralien,
            'aVoteAustralien' => $aVoteAustralien,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public static function afficherFormulaireCreation() : void {
        self::verifierConnexion();
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Création Question", 'url' => "null"]
        ];
        self::afficherVue('vueGenerale.php',
            ['titre' => 'Formulaire de création d\'une question',
            'cheminCorpsVue' => 'question/formulaireCreation.php',
            'breadcrumbs' => $breadcrumbs,
            ]);
    }

    public static function creerDepuisFormulaire() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['titre']) || $_REQUEST['titre'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi de titre");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if (!isset($_REQUEST['typeScrutin']) || $_REQUEST['typeScrutin'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi de type scrutin");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        $typeScrutin = $_REQUEST['typeScrutin'];
        if($typeScrutin != 'jugement_majoritaire' && $typeScrutin != 'vote_australien') {
            MessageFlash::ajouter("warning", "Le type de scrutin n'est pas conforme");
            self::rediriger("question", "afficherFormulaireCreation");
        }
        if($typeScrutin == 'jugement_majoritaire' &&
            (!isset($_REQUEST['mention']) || !is_array($_REQUEST['mention']) || count($_REQUEST['mention']) < 2)) {
            MessageFlash::ajouter("warning", "Il faut au moins deux mentions");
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

        $question = new Question(null,$_REQUEST['titre'], $_REQUEST['commentaire'],
            new DateTime($_REQUEST['datePropositionDebut']), new DateTime($_REQUEST['datePropositionFin']),
            new DateTime($_REQUEST['dateVoteDebut']), new DateTime($_REQUEST['dateVoteFin']), $_REQUEST['typeScrutin'],
            isset($_REQUEST['afficherClassement']) ? 1 : 0, ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $retour = (new QuestionRepository())->ajouter($question);

        if (!$retour) {
            MessageFlash::ajouter("warning", "Question non créée");
            self::rediriger("question", "afficherFormulaireCreation");
        }

        if (
            isset($_REQUEST['section']) && is_array($_REQUEST['section']) &&
            isset($_REQUEST['commentaireSection']) && is_array($_REQUEST['commentaireSection'])
        ) {
            $idQuestion = $question->getIdQuestion();
            foreach ($_REQUEST['section'] as $i => $titreSection) {
                $commentaire = $_REQUEST['commentaireSection'][$i] ?? null;
                if (!empty($titreSection)) {
                    $section = new Section(
                        null,
                        $idQuestion,
                        $titreSection,
                        $commentaire
                    );
                    (new SectionRepository())->ajouter($section);
                }
            }
        }


        if (
            $typeScrutin === 'jugement_majoritaire' &&
            isset($_REQUEST['mention']) && is_array($_REQUEST['mention'])
        ) {
            $idQuestion = $question->getIdQuestion();
            foreach ($_REQUEST['mention'] as $ordre => $nomMention) {
                $nomMention = trim($nomMention);
                if (!empty($nomMention)) {
                    $mention = new Mention(null, $nomMention, $idQuestion,$ordre + 1
                    );
                    (new MentionRepository())->ajouter($mention);
                }
            }
        }
        MessageFlash::ajouter("success", "Question créée");
        self::rediriger("question", "afficherListeUtilisateur");
    }

    public static function supprimer(){
        self::verifierConnexion();
        self::verifierIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        self::verfierQuestionExiste($question);
        self::verifierOrganisateur($idQuestion);
        self::verifierLogin();
        (new QuestionRepository())->supprimerParLogin([$idQuestion]);
        MessageFlash::ajouter("success", "Question supprimée");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherFormulaireMiseAJour(){
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi d'id");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        self::verifierOrganisateur($idQuestion);
        self::verifierLogin();
        $question =  (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        $sections = (new SectionRepository())->recupererParQuestion($idQuestion);
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Modification Question", 'url' => "null"]
        ];

        self::afficherVue('vueGenerale.php',[
            'titre' => 'Formulaire de modification',
            'question' => $question,
            'sections' => $sections,
            'mentions' => $mentions,
            'breadcrumbs' => $breadcrumbs,
            'cheminCorpsVue' => 'question/formulaireMiseAJour.php'
        ]);
    }

    public static function mettreAJour(){
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == null) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi d'id");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        self::verifierOrganisateur($idQuestion);
        self::verifierLogin();

        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        $question->setCommentaire($_REQUEST['commentaire'] ?? "");
        (new QuestionRepository())->mettreAJour($question);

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
                        $question->getIdQuestion(),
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

    public static function verifierIdQuestion(): void
    {
        if (!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function estOrgaQuestion(array $questions): array
    {
        $estOrga = [];
        for ($i = 0; $i < sizeof($questions); $i++) {
            $estOrga[$i] = ConnexionUtilisateur::estOrganisateur($questions[$i]->getIdQuestion());
        }
        return $estOrga;
    }

    public static function aLoginInconnu(): bool
    {
        return (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null;
    }

    public static function verfierQuestionExiste(?AbstractDataObject $question): void
    {
        if ($question == null) {
            MessageFlash::ajouter("danger", "La question n'existe pas");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function verifierOrganisateur(mixed $idQuestion): void
    {
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estOrganisateur($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas l'organisateur de cette question");
            self::rediriger("question", "afficherListe");
        }
    }

    public static function verifierLogin(): void
    {
        if (ConnexionUtilisateur::estAdministrateur() && self::aLoginInconnu()) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
    }

}
?>
