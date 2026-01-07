<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Lib\MotDePasse;
use App\Vote\Lib\VerificationEmail;
use App\Vote\Modele\DataObject\CoAuteur;
use App\Vote\Modele\DataObject\Groupe;
use App\Vote\Modele\DataObject\Participer;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\Repository\CoAuteurRepository;
use App\Vote\Modele\Repository\GroupeRepository;
use App\Vote\Modele\Repository\ParticiperRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Service\Service;
use DateMalformedStringException;
use DateTime;

class ControleurUtilisateur extends ControleurGenerique
{

    /**
     * reourne un objet Utilisateur instancié à partir des informations d'un tableau et le retourne
     * @param array $tableauDonneesFormulaire
     * @return Utilisateur
     */
    private static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Utilisateur
    {
        $infos = [
            'login' => $tableauDonneesFormulaire['login'],
            'nom' => $tableauDonneesFormulaire['nom'],
            'prenom' => $tableauDonneesFormulaire['prenom'],
            'mdpHache' => MotDePasse::hacher($tableauDonneesFormulaire['mdp']),
            'email' => "",
            'emailAValider' => $tableauDonneesFormulaire['email'],
            'nonce' => MotDePasse::genererChaineAleatoire(),
            'estAdmin' => isset($tableauDonneesFormulaire['estAdmin']) ? 1 :0
        ];
        return (new UtilisateurRepository())->construireDepuisTableauSQL($infos);
    }

    /**
     * affiche la page de détail d'un utilisateur s'il est connecté et que les informations du query string sont
     * conformes
     * @return void
     */
    public static function afficherDetail() : void {
        ControleurGenerique::verifierConnexionEtLogin();
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        self::verifierUtilisateurExiste($utilisateur);
        if(Service::utilisateurConnecteNAPasLogin($login)) {
            MessageFlash::ajouter("warning", "Les informations personnelles ne sont visibles 
            que pour l'utilisateur connecté.");
            ControleurGenerique::redirigerVersDetailUtilisateurConnecte();
        }
        ControleurGenerique::verifierAdministrateurLogin();
        ControleurGenerique::afficherVueGenerale([
            "titre" => "Détails d'un utilisateur",
                "cheminCorpsVue" => "utilisateur/detail.php",
                'utilisateur' => $utilisateur,
                'groupes' => (new GroupeRepository())->recupererNomGroupeParLoginUtilisateur($login)
        ]);
    }

    /**
     * affiche le formulaire d'inscription d'un utilisateur
     * @return void
     */
    public static function afficherFormulaireCreation() : void {
        ControleurGenerique::afficherVueGenerale([
            "titre" => "Formulaire de création d'un utilisateur",
                "cheminCorpsVue" => "utilisateur/formulaireCreation.php"]);
    }

    /**
     * crée un utilisateur à partir des informations du query string si elles sont conformes
     * @return void
     * @throws DateMalformedStringException
     */
    public static function creerDepuisFormulaire() : void {
        if(Service::absentDansQueryStringOuNul('login')
            || Service::absentDansQueryStringOuNul('nom')
            || Service::absentDansQueryStringOuNul('prenom')
            || Service::absentDansQueryStringOuNul('dateNaissance')
            || Service::absentDansQueryStringOuNul('mdp')
            || Service::absentDansQueryStringOuNul('mdp2')
            || Service::absentDansQueryStringOuNul('email')
        ) {
            MessageFlash::ajouter("warning", "Données manquantes.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        $dateActuelle = new DateTime('today');
        $dateSaisie = new DateTime($_REQUEST['dateNaissance']);
        if ($dateSaisie > $dateActuelle){
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être postérieur à la date actuelle.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        if ($dateSaisie < $dateActuelle->modify('-100 years')){
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être aussi ancienne.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur != null) {
            MessageFlash::ajouter("warning", "Ce login est déjà utilisé.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        if($_REQUEST['mdp'] != $_REQUEST['mdp2']) {
            MessageFlash::ajouter("warning", "Mots de passe distincts.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        if(!filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL)) {
            MessageFlash::ajouter("warning", "L'email n'est pas conforme.");
            self::redirigerVersFormulaireCreationUtilisateur();
        }
        if(self::estAdminPresentDansQueryStringEtEstAdministrateur()){
            unset($_REQUEST['estAdmin']);
        }
        $utilisateur = self::construireDepuisFormulaire($_REQUEST);
        $retour = (new UtilisateurRepository())->ajouter($utilisateur);
        if ($retour) {
            VerificationEmail::envoiEmailValidation($utilisateur);
            MessageFlash::ajouter("success", "Utilisateur créé");
            self::redirigerVersFormulaireConnexion();
        } else {
            MessageFlash::ajouter('warning','Utilisateur non créé');
            self::redirigerVersFormulaireCreationUtilisateur();
        }
    }

    /**
     * supprime le compte d'un utilisateur à partir des informations du query string si elles sont conformes
     * si l'utilisateur est connecté et qu'il supprime son compte ou qu'il est administrateur
     * @return void
     */
    public static function supprimer() : void {
        ControleurGenerique::verifierConnexionEtLogin();
        $login= $_REQUEST['login'];
        if (Service::utilisateurConnecteNAPasLogin($login)) {
            MessageFlash::ajouter('danger',"La suppression n'est possible que pour l'utilisateur connecté !");
            ControleurGenerique::redirigerVersDetailUtilisateurConnecte();
        }
        ControleurGenerique::verifierAdministrateurLogin();
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        self::verifierUtilisateurExiste($utilisateur);
        (new UtilisateurRepository())->supprimerParLogin([$login]);
        if(ConnexionUtilisateur::estUtilisateur($login)){
            ConnexionUtilisateur::deconnecter();
        }
        MessageFlash::ajouter("success", "Utilisateur supprimé");
        self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
    }

    /**
     * affiche le formulaire de mise à jour des informations d'un utilisateur à partir des informations du query string
     * si elles sont conformes, que l'utilisateur est connecté et qu'il modifie ses propres informations
     * ou qu'il est administrateur
     * @return void
     */
    public static function afficherFormulaireMiseAJour() : void {
        ControleurGenerique::verifierConnexionEtLogin();
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        self::verifierUtilisateurExiste($utilisateur);
        if (Service::utilisateurConnecteNAPasLogin($login)) {
            MessageFlash::ajouter('danger',"La mise à jour n'est possible que pour l'utilisateur connecté !");
            ControleurGenerique::redirigerVersDetailUtilisateurConnecte();
        }
        ControleurGenerique::verifierAdministrateurLogin();
        ControleurGenerique::afficherVueGenerale([
                "titre" => "Formulaire de mise à jour d'un utilisateur",
                'cheminCorpsVue' => 'utilisateur/formulaireMiseAJour.php',
                'utilisateur' => $utilisateur]);
    }

    /**
     * mets à jour les informations d'un utilisateur à partir des informations du query string si elles sont conformes,
     * que l'utilisateur est connecté et qu'il modifie ses propres informations ou qu'il est administrateur
     * @return void
     */
    public static function mettreAJour() : void {
        ControleurGenerique::verifierConnexionEtLogin();
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        self::verifierUtilisateurExiste($utilisateur);
        if (Service::utilisateurConnecteNAPasLogin($login)) {
            MessageFlash::ajouter('danger', 'La mise à jour n’est possible que pour l’utilisateur connecté');
            self::redirigerVersFormulaireMiseAJourUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        ControleurGenerique::verifierAdministrateurLogin();
        foreach (["nom", "prenom", "mdpAncien", "mdp", "mdp2", "email"] as $champAttendu) {
            if(Service::absentDansQueryStringOuNul($champAttendu)){
                MessageFlash::ajouter('warning',"Données manquantes.");
                self::redirigerVersFormulaireMiseAJourUtilisateur($login);
            }
        }
        $mdp = $_REQUEST['mdp'];
        if ($mdp != $_REQUEST['mdp2']) {
            MessageFlash::ajouter('warning','Mots de passe distincts');
            self::redirigerVersFormulaireMiseAJourUtilisateur($login);
        }
        if (!MotDePasse::verifier($_REQUEST['mdpAncien'], $utilisateur->getMdpHache())){
            MessageFlash::ajouter('warning','Ancien mot de passe erroné');
            self::redirigerVersFormulaireMiseAJourUtilisateur($login);
        }
        $email = $_REQUEST['email'];
        if($email != $utilisateur->getEmail()) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                MessageFlash::ajouter('warning', "L'email n'est pas conforme.");
                self::redirigerVersFormulaireMiseAJourUtilisateur($login);
            }
            $utilisateur->setEmailAValider($email);
            $utilisateur->setNonce(MotDePasse::genererChaineAleatoire());
            VerificationEmail::envoiEmailValidation($utilisateur);
        }
        if(self::estAdminPresentDansQueryStringEtEstAdministrateur()){
            $utilisateur->setEstAdmin(1);
        }
        $utilisateur->setNom($_REQUEST['nom']);
        $utilisateur->setPrenom($_REQUEST['prenom']);
        $utilisateur->setMdpHache(MotDePasse::hacher($mdp));
        (new UtilisateurRepository())->mettreAjour($utilisateur);
        MessageFlash::ajouter("success", "Utilisateur modifié");
        self::redirigerVersDetailUtilisateur($login);
    }

    /**
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la page avec ses détails sinon
     * @return void
     */
    public static function afficherFormulaireConnexion() : void {
        ControleurGenerique::verifierDeconnexion();
        ControleurGenerique::afficherVueGenerale([
            "titre" => "Formulaire de Connexion",
                'cheminCorpsVue' => 'utilisateur/formulaireConnexion.php']);
    }

    /**
     * connecte l'utilisateur s'il n'était pas connecté et affiche la page avec ses détails
     * @return void
     */
    public static function connecter() : void {
        ControleurGenerique::verifierDeconnexion();
        ControleurGenerique::verifierLogin();
        if(Service::absentDansQueryStringOuNul('mdp')) {
            MessageFlash::ajouter("warning", "Mot de passe manquant.");
            self::redirigerVersFormulaireConnexion();
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        self::verifierUtilisateurExiste($utilisateur);
        if(!MotDePasse::verifier($_REQUEST['mdp'], $utilisateur->getMdpHache())) {
            MessageFlash::ajouter("warning", "Mot de passe incorrect.");
            self::redirigerVersFormulaireConnexion();
        }
        if(!VerificationEmail::aValideEmail($utilisateur)) {
            MessageFlash::ajouter("warning", "Vous n'avez pas validé votre email.");
            self::redirigerVersFormulaireConnexion();
        }
        ConnexionUtilisateur::connecter($login);
        MessageFlash::ajouter("success", "Utilisateur connecté");
        self::redirigerVersDetailUtilisateur($login);
    }

    /**
     * déconnecte l'utilisateur s'il est connecté et affiche la liste de toutes les questions
     * affiche le formulaire de connexion sinon
     * @return void
     */
    public static function deconnecter() : void {
        ControleurGenerique::verifierConnexion();
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter("success", "Utilisateur deconnecté");
        self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
    }

    /**
     * vérifie s'il y a un nonce dans le query string,
     * appelle la méthode de traitement d'un email,
     * affiche le formulaire de connexion si la validation du mail a été effectuée et que l'utilisateur n'est
     * pas connecté, affiche la vue de détail de l'utilisateur s'il est déjà connecté
     * affiche la liste de toutes les questions si le login n'est pas dans le query string, nul ou ne correspond
     * à aucun login de la BDD
     * @return void
     */
    public static function validerEmail() : void {
        ControleurGenerique::verifierLogin();
        if (Service::absentDansQueryStringOuNul('nonce')) {
            MessageFlash::ajouter("warning", "Nonce manquant.");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if(!VerificationEmail::traiterEmailValidation($_REQUEST['login'],$_REQUEST['nonce'])) {
            MessageFlash::ajouter("warning", "Erreur dans la validation du mail.");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        MessageFlash::ajouter('success', 'Adresse email validée');
        if(ConnexionUtilisateur::estConnecte()) {
            ControleurGenerique::redirigerVersDetailUtilisateurConnecte();
        }
        self::redirigerVersFormulaireConnexion();
    }

    /**
     * affiche le formulaire d'inscription de co-auteur pour une proposition à partir des informations du query
     * string si elles sont conformes et que l'utilisateur connecté est l'auteur, un co-auteur ou un administrateur
     * @return void
     */
    public static function afficherFormulaireInscriptionCoAuteur() : void {
        $proposition = self::verificationInscriptionCoAuteur()[1];

        $idQuestion = $proposition->getIdQuestion();
        $idQuestionURL = rawurlencode($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Inscription CoAuteur", 'url' => "null"],
        ];

        ControleurGenerique::afficherVueGenerale([
            "titre" => "Formulaire d'inscription d'un Co-Auteur",
                'cheminCorpsVue' => 'utilisateur/formulaireInscriptionCoAuteur.php',
                'proposition' => $proposition,
                'breadcrumbs' => $breadcrumbs,
            ]);
    }

    /**
     * inscrit un co-auteur à une proposition à partir des informations du query string si elles sont conformes
     * et si l'utilisateur connecté est l'auteur de la proposition, un co-auteur ou un administrateur
     * @return void
     */
    public static function inscrireCoAuteur() : void {
        list($idProposition, $proposition) = self::verificationInscriptionCoAuteur();
        if(Service::absentDansQueryStringOuNul('loginCoAuteur')) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de Co-Auteur.");
            self::rediriger("proposition", "afficherFormulaireInscriptionCoAuteur", ['idProposition' => $idProposition]);
        }
        $loginCoAuteur = $_REQUEST['loginCoAuteur'];
        if($proposition->getLoginAuteur() == $loginCoAuteur || (new CoAuteurRepository())->estCoAuteurProposition($loginCoAuteur,$idProposition)) {
            MessageFlash::ajouter("warning", "Cet utilisateur est déjà auteur pour cette proposition.");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if(!(new ParticiperRepository())->estParticipantQuestion($loginCoAuteur,$proposition->getIdQuestion())) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas inscrire cet utilisateur.");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        if(!VerificationEmail::aValideEmail((new UtilisateurRepository())->recupererParClePrimaire([$loginCoAuteur]))) {
            MessageFlash::ajouter("warning", "Cet utilisateur doit d'abord valider son email.");
            self::redirigerVersVueListeQuestions(); // redirige vers la vue de liste des questions
        }
        $coAuteur = new CoAuteur($loginCoAuteur, $idProposition );
        $retour = (new CoAuteurRepository())->ajouter($coAuteur);
        if ($retour) {
            MessageFlash::ajouter("success", "Co-Auteur inscrit");
        } else {
            MessageFlash::ajouter('warning','Co-Auteur non inscrit');
        }
        self::redirigerVersVueListeQuestions();
    }

    /**
     * affiche le formulaire d'inscription de participants pour une question si l'utilisateur connecté est
     * l'organisateur de la question
     * @return void
     */
    public static function afficherFormulaireInscriptionParticipant() : void {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
        ControleurGenerique::verifierOrganisateur($idQuestion);
        ControleurGenerique::verifierAdministrateurLogin();
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Inscription Question", 'url' => "null"]
        ];
        ControleurGenerique::afficherVueGenerale([
            "titre" => "Formulaire d'inscription d'un Co-Auteur",
                'cheminCorpsVue' => 'utilisateur/formulaireInscriptionParticipant.php',
                'breadcrumbs' => $breadcrumbs,
                'idQuestion' => $idQuestion,
                'groupes' => (new GroupeRepository())->recupererNomGroupeParLoginUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte())
        ]);
    }

    /**
     * inscrit un utilisateur en tant que participant à une question à partir des informations du query string si elles
     * sont conformes
     * @return void
     */
    public static function inscrireParticipant() : void {
        ControleurGenerique::verifierConnexionEtIdQuestion();
        $idQuestion = $_REQUEST['idQuestion'];
        /** @var Question $question */
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        ControleurGenerique::verifierQuestionExiste($question);
        ControleurGenerique::verifierOrganisateur($idQuestion);
        ControleurGenerique::verifierAdministrateurLogin();

        if(Service::absentDansQueryStringOuNul('loginParticipant') && Service::absentDansQueryStringOuNul('groupeParticipant')) {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de Participant ou de Groupe");
            self::redirigerVersVueListeQuestions();
        }

        $loginAInscrire = [];
        if (!Service::absentDansQueryStringOuNul('loginParticipant')) {
            $loginAInscrire[] = $_REQUEST['loginParticipant'];
        }
        if (!Service::absentDansQueryStringOuNul('groupeParticipant')) {
            $nomGroupe = $_REQUEST['groupeParticipant'];
            $membres = (new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe);
            $loginAInscrire = array_merge($loginAInscrire, $membres);
        }

        $count = 0;
        foreach ($loginAInscrire as $loginParticipant) {
            /** @var Utilisateur $utilisateur */
            $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$loginParticipant]);

            if ($utilisateur == null){continue;}

            if ($question->getLoginOrganisateur() == $loginParticipant) {continue;}

            if ((new ParticiperRepository())->estParticipantQuestion($loginParticipant, $idQuestion)) {continue;}

            if (!VerificationEmail::aValideEmail($utilisateur)) {continue;}

            $participant = new Participer($loginParticipant, $idQuestion);
            $retour = (new ParticiperRepository())->ajouter($participant);
            if ($retour) {
                VerificationEmail::envoiEmailQuestionMailjet((new UtilisateurRepository())->recupererParClePrimaire([$loginParticipant]), $question);
                $count++;
            }
        }
        if ($count > 0) {
            MessageFlash::ajouter("success", "$count participant(s) inscrit(s)");
        } else {
            MessageFlash::ajouter("warning", "Aucun participant inscrit (déjà inscrit ou invalide)");
        }
        self::redirigerVersVueListeQuestions();
    }

    /**
     * affiche le formulaire de connexion si l'utilisateur n'est pas connecté
     * affiche la liste de toutes les questions si l'idProposition n'est pas dans le query string, qu'il est nul
     * ou s'il ne correspond à aucune proposition dans la BDD
     * retourne un tableau avec l'id de la proposition et la proposition
     * @return array
     */
    public static function verificationInscriptionCoAuteur(): array
    {
        ControleurGenerique::verifierConnexionEtIdProposition();
        $idProposition = $_REQUEST['idProposition'];
        /** @var Proposition $proposition */
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        self::verifierPropositionExiste($proposition);
        self::verifierAuteur($idProposition);
        ControleurGenerique::verifierAdministrateurLogin();
        return array($idProposition, $proposition);
    }

    /**
     * retourne vrai si le paramètre estAdmin est dans le query string et que l'utilisateur connecté est administrateur
     * faux sinon
     * @return bool
     */
    public static function estAdminPresentDansQueryStringEtEstAdministrateur(): bool
    {
        return isset($_REQUEST['estAdmin']) && ConnexionUtilisateur::estAdministrateur();
    }

    /**
     * redirige vers le formulaire de création d'un utilisateur
     * @return void
     */
    public static function redirigerVersFormulaireCreationUtilisateur(): void
    {
        ControleurGenerique::rediriger("utilisateur", "afficherFormulaireCreation");
    }

    /**
     * redirige vers le formulaire de mise à jour de l'utilisateur qui a pour login le paramètre de la fonction
     * @param string $login
     * @return void
     */
    public static function redirigerVersFormulaireMiseAJourUtilisateur(string $login): void
    {
        ControleurGenerique::rediriger("utilisateur", "afficherFormulaireMiseAJour",
            ['login' => $login]);
    }

    /**
     * redirige vers la vue de liste des questions si l'utilisateur passée en paramètre est nul
     * @param Utilisateur|null $utilisateur
     * @return void
     */
    public static function verifierUtilisateurExiste(?Utilisateur $utilisateur): void
    {
        if ($utilisateur == null) {
            MessageFlash::ajouter("warning", "Utilisateur inexistant.");
            ControleurGenerique::redirigerVersDetailUtilisateurConnecte();
        }
    }

}