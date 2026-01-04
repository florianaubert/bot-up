<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Service\Service;

class ControleurGenerique
{

    /**
     * affiche la vue passée en paramètre de la fonction
     * @param string $cheminVue indique le chemin vers une vue existante
     * @param array $parametres paramètres supplémentaires requis par la vue à afficher
     * @return void
     */
    protected static function afficherVue(string $cheminVue, array $parametres = []) : void
    {
        $messagesFlash = MessageFlash::lireTousMessages(); // affiche les messages flash
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    /**
     * affiche la vue passé en paramètre de la fonction depuis la vue Générale
     * @param array $parametres paramètres supplémentaires requis par la vue à afficher
     * @return void
     */
    public static function afficherVueGenerale( array $parametres = []) : void
    {
        self::afficherVue('vueGenerale.php', $parametres);
    }

    /**
     * redirige vers l'url passé en paramètre
     * @param string $url l'url vers lequel la redirection sera faite
     * @return void
     */
    protected static function redirigerVersURL(string $url) : void
    {
        header("Location: $url");
        exit();
    }

    /**
     * redirige vers l'url construit à partir des paramètres de la fonction
     * @param string $controleur valeur de controleur dans le query string
     * @param string $action valeur de action dans le query string
     * @param array $query paramètres supplémentaires à ajouter dans le query string
     * @return void
     */
    public static function rediriger(string $controleur = "", string $action = "", array $query = []) : void
    {
        $tableauQueryString = [];
        if($action != "") {
            $tableauQueryString[] = "action=$action";
        }
        if($controleur != "") {
            $tableauQueryString[] = "controleur=$controleur";
        }
        foreach ($query as $name => $value) {
            $valueURL = rawurlencode($value); // transforme le String $value pour l'utiliser dans un url
            $tableauQueryString[] = "$name=$valueURL";
        }
        $queryString = !empty($tableauQueryString) ? ("?" . join("&", $tableauQueryString)) : "";
        // si $tableauQueryString n'est pas vide, $queryString vaut ? plus la concaténation de $tableauQueryString en les séparant par &
        $url = "controleurFrontal.php" . $queryString; // crée l'url à partir du controleur frontal et de $queryString
        self::redirigerVersURL($url);
    }

    /**
     * redirige vers la vue de liste des questions
     * @return void
     */
    public static function redirigerVersVueListeQuestions(): void
    {
        self::rediriger("question", "afficherListe");
    }

    /**
     * redirige vers la vue de détail de l'utilisateur dont le login est passé en paramètre
     * @param string $login
     * pré-requis : le login passé en paramètre correspond à un login dans la BDD
     * @return void
     */
    public static function redirigerVersDetailUtilisateur(string $login): void
    {
        self::rediriger("utilisateur", "afficherDetail",
            ['login' => $login]);
    }

    /**
     * redirige vers la vue de détail de l'utilisateur connecté
     * @return void
     */
    public static function redirigerVersDetailUtilisateurConnecte(): void
    {
        self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }

    /**
     * redirige vers la vue du formulaire de création d'une question
     * @return void
     */
    public static function redirigerVersFormulaireCreationProposition(): void
    {
        self::rediriger("proposition", "afficherFormulaireCreation");
    }

    /**
     * redirige vers la liste des propositions de la question qui a pour id l'id passé en paramètre
     * @param int $idQuestion
     * @return void
     */
    public static function redirigerVersListePropositionsParQuestion(int $idQuestion): void
    {
        self::rediriger("proposition", "afficherListeParQuestion", ['idQuestion'=>$idQuestion]);
    }

    /**
     * redirige vers le formulaire de connexion
     * @return void
     */
    public static function redirigerVersFormulaireConnexion(): void
    {
        self::rediriger("utilisateur", "afficherFormulaireConnexion");
    }

    /**
     * redirige vers la vue de liste des questions si l'utilisateur n'est ni administrateur
     * ni organisateur de la question d'id passé en paramètre
     * @param int $idQuestion
     * @return void
     */
    public static function verifierOrganisateur(int $idQuestion): void
    {
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estOrganisateur($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas l'organisateur de cette question");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si l'utilisateur n'est ni administrateur
     * ni auteur ni co-auteur de la proposition d'id passé en paramètre
     * @param int $idProposition
     * @return void
     */
    public static function verifierAuteur(int $idProposition) : void
    {
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si la question passée en paramètre est nulle
     * @param Question|null $question
     * @return void
     */
    public static function verifierQuestionExiste(?Question $question): void
    {
        if ($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si la question est finie
     * @param Question|null $question
     * @return void
     */
    public static function verifierQuestionFinie(?Question $question): void
    {
        $dateVoteFin = $question->getDateVoteFin()->format("Y-m-d");
        $estFini = strtotime($dateVoteFin) <= time();
        if ($estFini) {
            MessageFlash::ajouter("warning", "La question est finie");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si la question est privé et que l'utilisateur ne participe pas à cette question
     * @param Question $question
     * @return void
     */
    public static function peutVoirQuestion(Question $question) : void
    {
        if ($question->isPrive() && (!ConnexionUtilisateur::estParticipant($question->getIdQuestion()) &&
                !ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estOrganisateur($question->getIdQuestion()))) {
            MessageFlash::ajouter("warning", "Vous n'avez pas accès à cette question");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si la proposition passée en paramètre est nulle
     * @param ?Proposition $proposition
     * @return void
     */
    public static function verifierPropositionExiste(?Proposition $proposition): void
    {
        if ($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas");
            ControleurGenerique::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
    }

    /**
     * redirige vers la vue de liste des questions si idQuestion n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierIdQuestion(): void
    {
        if (Service::absentDansQueryStringOuNul('idQuestion')) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si idProposition n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierIdProposition(): void
    {
        if (Service::absentDansQueryStringOuNul('idProposition')) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers la vue de liste des questions si login n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierLogin(): void
    {
        if (Service::absentDansQueryStringOuNul('login')) {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::redirigerVersDetailUtilisateurConnecte();
        }
    }

    /**
     * redirige vers la vue de liste des questions si l'utilisateur est administrateur et a un login qui n'est pas dans
     * la base de données
     * @return void
     */
    public static function verifierAdministrateurLogin(): void
    {
        if (ConnexionUtilisateur::estAdministrateur() && Service::aLoginInconnu()) {
            MessageFlash::ajouter("warning", "Login incconu.");
            ControleurGenerique::redirigerVersVueListeQuestions();
        }
    }

    /**
     * redirige vers le formulaire de connexion si l'utilisateur n'est pas connecté
     * @return void
     */
    public static function verifierConnexion(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez vous connecter pour effectuer cette action.");
            self::redirigerVersFormulaireConnexion();
        }
    }

    /**
     * redirige vers la vue de détail de l'utilisateur s'il est connecté
     * @return void
     */
    public static function verifierDeconnexion(): void
    {
        if (ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("success", "Vous êtes déjà connecté");
            self::redirigerVersDetailUtilisateurConnecte();
        }
    }

    /**
     * redirige vers le formulaire de connexion si l'utilisateur n'est pas connecté
     * redirige vers la vue de liste des questions si idQuestion n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierConnexionEtIdQuestion() : void
    {
        ControleurGenerique::verifierConnexion();
        ControleurGenerique::verifierIdQuestion();
    }

    /**
     * redirige vers le formulaire de connexion si l'utilisateur n'est pas connecté
     * redirige vers la vue de liste des questions si login n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierConnexionEtLogin() : void
    {
        ControleurGenerique::verifierConnexion();
        ControleurGenerique::verifierLogin();
    }

    /**
     * redirige vers le formulaire de connexion si l'utilisateur n'est pas connecté
     * redirige vers la vue de liste des questions si idProposition n'est pas dans le queryString ou qu'il est null
     * @return void
     */
    public static function verifierConnexionEtIdProposition() : void
    {
        ControleurGenerique::verifierConnexion();
        ControleurGenerique::verifierIdProposition();
    }

}