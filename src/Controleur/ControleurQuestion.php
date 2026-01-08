<?php
namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\MotCle;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Modele\Repository\CoAuteurRepository;
use App\Vote\Modele\Repository\MentionRepository;
use App\Vote\Modele\Repository\MotCleRepository;
use App\Vote\Modele\Repository\ParticiperRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\SectionRepository;
use App\Vote\Modele\Repository\VoteAustralienRepository;
use App\Vote\Service\Service;
use DateMalformedStringException;
use DateTime;

class ControleurQuestion extends ControleurGenerique
{

    /**
     * affiche la liste de toutes les questions
     * @return void
     */
    public static function afficherListe(): void
    {
        /** @var Question[] $questions */
        $recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
        $motCle = isset($_GET['motCle']) ? trim($_GET['motCle']) : '';

        if ($motCle !== '') {
            $questions = (new QuestionRepository())->recupererParMotCleExact($motCle);
            $sousTitre = "Questions avec le mot clé : " . htmlspecialchars($motCle);
        } elseif ($recherche === '') {
            $questions = (new QuestionRepository())->recuperer();
            $sousTitre = "Liste de toutes les questions";
        } else {
            $motsCles = explode(' ', $recherche);
            $questionRepository = new QuestionRepository();
            $questions = $questionRepository->recupererParMotsCles($motsCles);
            $sousTitre = "Résultats de la recherche : " . htmlspecialchars($recherche);
        }
        $tousLesMotsCles = (new MotCleRepository())->recupererTousLesMotsUniques();
        self::lancerListe($questions, $tousLesMotsCles, $sousTitre);
    }

    public static function lancerListe(array $questions, array $tousLesMotsCles = [], string $sousTitre = "Liste de toutes les questions"): void
    {
        $estOrga = Service::estOrgaQuestion($questions);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => null],
        ];

        self::afficherVueGenerale([
            'titre' => 'Liste des questions',
            'sousTitre' => $sousTitre,
            'questions' => $questions,
            'cheminCorpsVue' => 'question/liste.php',
            'breadcrumbs' => $breadcrumbs,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'aLoginInconnu' => Service::aLoginInconnu(),
            'estOrga' => $estOrga,
            'listePersonnelle' => false,
            'tousLesMotsCles' => $tousLesMotsCles,
        ]);
    }

    /**
     * affiche la liste des questions créées par l'utilisateur connecté
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si l'utilisateur n'a pas créé de question
     * @return void
     */
    public static function afficherListeUtilisateur(): void
    {
        ControleurGenerique::verifierConnexion();
        /** @var Question[] $questionsOrganisateur */
        // récupère toutes les questions de la base de données dont l'organisateur est l'utilisateur connecté
        $loginUtilisateurConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $questionsOrganisateur = (new QuestionRepository())->recupererParLoginOrganisateur($loginUtilisateurConnecte);
        $questionsParticipant = (new ParticiperRepository())->recupererParLoginParticipant($loginUtilisateurConnecte);
        $questionsAuteur = (new PropositionRepository())->recupererParLoginAuteur($loginUtilisateurConnecte);
        $questionsCoAuteur = (new CoAuteurRepository())->recupererParLoginCoAuteur($loginUtilisateurConnecte);
        $estOrga = Service::estOrgaQuestion($questionsOrganisateur);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'null'],
        ];

        self::afficherVueGenerale([
            'titre' => 'Liste des questions d\'un utilisateur',
            'sousTitre' => 'Liste de toutes vos questions',
            'questionsOrganisateur' => $questionsOrganisateur,
            'questionsParticipant' => $questionsParticipant,
            'questionsAuteur' => $questionsAuteur,
            'questionsCoAuteur' => $questionsCoAuteur,
            'cheminCorpsVue' => 'question/listeUtilisateur.php',
            'breadcrumbs' => $breadcrumbs,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'aLoginInconnu' => Service::aLoginInconnu(),
            'estOrga' => $estOrga,
            'listePersonnelle' => true,
        ]);
    }

    /**
     * affiche la page de détail d'une question
     * affiche la liste de toutes les questions si l'id de la question n'est pas dans le query string, est nul
     * ou si il n'y a pas de question correspondant à cet id
     * @return void
     */
    public static function afficherDetail(): void
    {
        ControleurGenerique::verifierIdQuestion();
        /** @var int $idQuestion */
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
        ControleurGenerique::peutVoirQuestion($question);
        /** @var Section[] $sections */
        $sections = (new SectionRepository())->recupererParQuestion($idQuestion);
        $estVoteAustralien = $question->getTypeScrutin() == "vote_australien";
        $aVoteAustralien = ConnexionUtilisateur::estConnecte() && $estVoteAustralien &&
            (new VoteAustralienRepository())->aVotePourQuestion(
                $idQuestion,
                ConnexionUtilisateur::getLoginUtilisateurConnecte()
            );

        $motsCles = (new MotCleRepository())->recupererParQuestion($idQuestion);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "null"]
        ];
        self::afficherVueGenerale([
            'titre' => 'Détail d\'une Question',
            'cheminCorpsVue' => 'question/detail.php',
            'question' => $question,
            'sections' => $sections,
            'estParticipant' => ConnexionUtilisateur::estParticipant($idQuestion),
            'estVoteAustralien' => $estVoteAustralien,
            'aVoteAustralien' => $aVoteAustralien,
            'motsCles' => $motsCles,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * affiche le formulaire de création d'une question
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * @return void
     */
    public static function afficherFormulaireCreation(): void
    {
        ControleurGenerique::verifierConnexion();
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Création Question", 'url' => "null"]
        ];
        self::afficherVueGenerale([
            'titre' => 'Formulaire de création d\'une question',
            'cheminCorpsVue' => 'question/formulaireCreation.php',
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * crée une question avec tous les paramètres passés dans le query string et d'oragnisateur l'utilisateur connecté
     * affiche le formulaire de création d'une question si un des éléments requis à la création est manquant
     * ou non conforme
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * @return void
     * @throws DateMalformedStringException
     */
    public static function creerDepuisFormulaire(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('titre')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas saisi de titre");
        }
        if (Service::absentDansQueryStringOuNul('typeScrutin')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas saisi de type scrutin");
        }
        $typeScrutin = $_REQUEST['typeScrutin'];
        if ($typeScrutin != 'jugement_majoritaire' && $typeScrutin != 'vote_australien') {
            self::redirigerVersFormulaireCreationQuestion("Le type de scrutin n'est pas conforme");
        }
        if (
            $typeScrutin == 'jugement_majoritaire' &&
            (!Service::presentDansQueryStringEtArray('mention') || count($_REQUEST['mention']) < 2)
        ) {
            self::redirigerVersFormulaireCreationQuestion("Il faut au moins deux mentions");
        }
        if (Service::absentDansQueryStringOuNul('datePropositionDebut')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas choisi de date de début des propositions");
        }
        $datePropositionDebut = $_REQUEST['datePropositionDebut'];
        if (Service::absentDansQueryStringOuNul('datePropositionFin')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas choisi de date de fin des propositions");
        }
        $datePropositionFin = $_REQUEST['datePropositionFin'];
        if (Service::absentDansQueryStringOuNul('dateVoteDebut')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas choisi de date de début des votes");
        }
        $dateVoteDebut = $_REQUEST['dateVoteDebut'];
        if (Service::absentDansQueryStringOuNul('dateVoteFin')) {
            self::redirigerVersFormulaireCreationQuestion("Vous n'avez pas choisi de date de fin des votes");
        }
        $dateVoteFin = $_REQUEST['dateVoteFin'];

        if (Service::comparerDates(time(), $datePropositionDebut)) {
            self::redirigerVersFormulaireCreationQuestion("La date de début de proposition ne peut pas être antérieure 
            à la date actuelle");
        }
        if (Service::comparerDates($datePropositionDebut, $datePropositionFin)) {
            self::redirigerVersFormulaireCreationQuestion("La date de début de proposition doit être avant la 
            date de fin");
        }
        if (Service::comparerDates($dateVoteDebut, $dateVoteFin)) {
            self::redirigerVersFormulaireCreationQuestion("La date de début de vote doit être avant la date de fin");
        }
        if (Service::comparerDates($datePropositionFin, $dateVoteDebut)) {
            self::redirigerVersFormulaireCreationQuestion("La phase de proposition doit être avant la phase de vote");
        }

        $question = new Question(
            null,
            $_REQUEST['titre'],
            $_REQUEST['commentaire'],
            new DateTime($datePropositionDebut),
            new DateTime($datePropositionFin),
            new DateTime($dateVoteDebut),
            new DateTime($dateVoteFin),
            $typeScrutin,
            isset($_REQUEST['afficherClassement']) ? 1 : 0,
            ConnexionUtilisateur::getLoginUtilisateurConnecte(),
            isset($_REQUEST['prive']) ? 1 : 0
        );
        $retour = (new QuestionRepository())->ajouter($question);

        if (!$retour) {
            self::redirigerVersFormulaireCreationQuestion("Question non créée");
        }
        $idQuestion = $question->getIdQuestion();

        if (
            Service::presentDansQueryStringEtArray('section') &&
            Service::presentDansQueryStringEtArray('commentaireSection')
        ) {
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
            $typeScrutin == 'jugement_majoritaire' &&
            Service::presentDansQueryStringEtArray('mention')
        ) {
            foreach ($_REQUEST['mention'] as $ordre => $nomMention) {
                $nomMention = trim($nomMention);
                if (!empty($nomMention)) {
                    $mention = new Mention(
                        null,
                        $nomMention,
                        $idQuestion,
                        $ordre + 1
                    );
                    (new MentionRepository())->ajouter($mention);
                }
            }
        }

        if (Service::presentDansQueryStringEtArray('motCle')) {
            $tabMotsCles = array_unique($_REQUEST['motCle']);
            foreach ($tabMotsCles as $nomMotCle) {
                $nomMotCle = trim($nomMotCle);
                if (!empty($nomMotCle)) {
                    $motcle = new MotCle($nomMotCle, $idQuestion);
                    (new MotCleRepository())->ajouter($motcle);
                }
            }
        }

        MessageFlash::ajouter("success", "Question créée");
        self::rediriger("question", "afficherListeUtilisateur");
    }

    /**
     * supprime la question à partir de l'idQuestion du query string
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si le champ idQuestion n'est pas dans le query string ou est nul
     * si le champ idQuestion du query string ne correspond à aucune question de la base de données
     * ou si l'utilisateur n'est ni l'organisateur de la question ni administrateur
     * @return void
     */
    public static function supprimer(): void
    {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
        ControleurGenerique::verifierQuestionFinie($question);
        ControleurGenerique::verifierOrganisateur($idQuestion);
        ControleurGenerique::verifierAdministrateurLogin();
        (new QuestionRepository())->supprimerParLogin([$idQuestion]);
        MessageFlash::ajouter("success", "Question supprimée");
        self::redirigerVersVueListeQuestions();
    }

    /**
     * affiche le formulaire de mise à jour d'une question
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si l'utilisateur n'est ni l'organisateur de la question ni administrateur
     * @return void
     */
    public static function afficherFormulaireMiseAJour(): void
    {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        ControleurGenerique::verifierOrganisateur($idQuestion);
        ControleurGenerique::verifierAdministrateurLogin();
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionFinie($question);
        $sections = (new SectionRepository())->recupererParQuestion($idQuestion);
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);

        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Modification Question", 'url' => "null"]
        ];

        self::afficherVueGenerale([
            'titre' => 'Formulaire de modification',
            'question' => $question,
            'sections' => $sections,
            'mentions' => $mentions,
            'breadcrumbs' => $breadcrumbs,
            'cheminCorpsVue' => 'question/formulaireMiseAJour.php'
        ]);
    }

    /**
     * mets à jour la question à partir des informations du query string
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si le champ idQuestion n'est pas dans le query string ou est nul
     * ou si l'utilisateur n'est ni l'organisateur de la question ni administrateur
     * @return void
     */
    public static function mettreAJour(): void
    {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        /** @var int $idQuestion */
        $idQuestion = $_REQUEST['idQuestion'];
        ControleurGenerique::verifierOrganisateur($idQuestion);
        ControleurGenerique::verifierAdministrateurLogin();

        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if (!Service::absentDansQueryStringOuNul('commentaire')) {
            $question->setCommentaire($_REQUEST['commentaire']);
        }
        (new QuestionRepository())->mettreAJour($question);

        if (
            Service::presentDansQueryStringEtArray('titreSection') &&
            Service::presentDansQueryStringEtArray('commentaireSection')
        ) {
            $sectionRepo = new SectionRepository();

            foreach ($_REQUEST['titreSection'] as $i => $titreSection) {
                $commentaireSection = $_REQUEST['commentaireSection'][$i] ?? null;
                $idSection = $_REQUEST['sectionId'][$i] ?? null;

                $section = (new SectionRepository())->recupererParClePrimaire([$idSection]);
                $section->setCommentaireSection($commentaireSection);
                $sectionRepo->mettreAJour($section);
            }
        }
        MessageFlash::ajouter("success", "Question modifiée");
        self::redirigerVersVueListeQuestions();
    }

    /**
     * redirige vers le formulaire de création d'une question et crée un MesssageFlash à partir du string passé en
     * paramètre
     * @param string $message message du MessageFlash
     * @return void
     */
    public static function redirigerVersFormulaireCreationQuestion(string $message): void
    {
        MessageFlash::ajouter("warning", $message);
        self::rediriger("question", "afficherFormulaireCreation");
    }

}
?>