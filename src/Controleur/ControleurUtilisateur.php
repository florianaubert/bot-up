<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Lib\MotDePasse;
use App\Vote\Lib\VerificationEmail;
use App\Vote\Modele\DataObject\CoAuteur;
use App\Vote\Modele\DataObject\Participer;
use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\HTTP\Cookie;
use App\Vote\Modele\Repository\CoAuteurRepository;
use App\Vote\Modele\Repository\ParticiperRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use DateTime;

class ControleurUtilisateur extends ControleurGenerique
{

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

    public static function afficherDetail() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if ($utilisateur == null) {
            MessageFlash::ajouter("warning", "Le login ne correspond à aucun utilisateur.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if(!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login) {
            MessageFlash::ajouter("warning", "Les informations personnelles ne sont visibles 
            que pour l'utilisateur connecté.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Détails d'un utilisateur",
                "cheminCorpsVue" => "utilisateur/detail.php",
                'utilisateur' => $utilisateur]);
    }

    public static function afficherFormulaireCreation() : void {
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire de création d'un utilisateur",
                "cheminCorpsVue" => "utilisateur/formulaireCreation.php"]);
    }

    public static function creerDepuisFormulaire() : void {
        if(!(isset($_REQUEST['login'])
            && isset($_REQUEST['nom'])
            && isset($_REQUEST['prenom'])
            && isset($_REQUEST['dateNaissance'])
            && isset($_REQUEST['mdp'])
            && isset($_REQUEST['mdp2'])
            && isset($_REQUEST['email'])
        )) {
            MessageFlash::ajouter("warning", "Données manquantes.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        $dateActuelle = new DateTime('today');
        $dateSaisie = new DateTime($_REQUEST['dateNaissance']);
        if ($dateSaisie > $dateActuelle){
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être postérieur à la date actuelle.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        if ($dateSaisie < $dateActuelle->modify('-100 years')){
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être aussi ancienne.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur != null) {
            MessageFlash::ajouter("warning", "Ce login est déjà utilisé.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        if($_REQUEST['mdp'] != $_REQUEST['mdp2']) {
            MessageFlash::ajouter("warning", "Mots de passe distincts.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        if(!filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL)) {
            MessageFlash::ajouter("warning", "L'email n'est pas conforme.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        if(isset($_REQUEST['estAdmin']) && !ConnexionUtilisateur::estAdministrateur()){
            unset($_REQUEST['estAdmin']);
        }
        /** @var Utilisateur $utilisateur */
        $utilisateur = self::construireDepuisFormulaire($_REQUEST);
        $retour = (new UtilisateurRepository())->ajouter($utilisateur);
        if ($retour) {
            VerificationEmail::envoiEmailValidation($utilisateur);
            MessageFlash::ajouter("success", "Utilisateur créé");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        } else {
            MessageFlash::ajouter('warning','Utilisateur non créé');
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
    }

    public static function supprimer() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        $login= $_REQUEST['login'];
        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login) {
            MessageFlash::ajouter('danger',"La suppression n'est possible que pour l'utilisateur connecté !");
            self:self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("utilisateur", "afficherDetail");
        }
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Utilisateur inexistant.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        (new UtilisateurRepository())->supprimerParLogin([$login]);
        if(ConnexionUtilisateur::estUtilisateur($login)){
            ConnexionUtilisateur::deconnecter();
        }
        MessageFlash::ajouter("success", "Utilisateur supprimé");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherFormulaireMiseAJour() : void {
        self::verifierConnexion();
        if (!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Utilisateur inexistant.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login) {
            MessageFlash::ajouter('danger',"La mise à jour n'est possible que pour l'utilisateur connecté !");
            self:self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire de mise à jour d'un utilisateur",
                'cheminCorpsVue' => 'utilisateur/formulaireMiseAJour.php',
                'utilisateur' => $utilisateur]);
    }

    public static function mettreAJour() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Utilisateur inexistant.");
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login) {
            MessageFlash::ajouter('danger', 'La mise à jour n’est possible que pour l’utilisateur connecté');
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        foreach (["nom", "prenom", "mdpAncien", "mdp", "mdp2", "email"] as $champAttendu) {
            if(!isset($_REQUEST[$champAttendu]) || $_REQUEST[$champAttendu] == ""){
                MessageFlash::ajouter('warning',"Données manquantes.");
                self::rediriger("utilisateur", "afficherFormulaireMiseAJour",['login'=>$_REQUEST["login"]]);
            }
        }
        if ($_REQUEST['mdp'] != $_REQUEST['mdp2']) {
            MessageFlash::ajouter('warning','Mots de passe distincts');
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour",['login'=>$_REQUEST["login"]]);
        }
        if (!MotDePasse::verifier($_REQUEST['mdpAncien'], $utilisateur->getMdpHache())){
            MessageFlash::ajouter('warning','Ancien mot de passe erroné');
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour",['login'=>$_REQUEST["login"]]);
        }
        if($_REQUEST['email'] != $utilisateur->getEmail()) {
            if (!filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL)) {
                MessageFlash::ajouter('warning', "L'email n'est pas conforme.");
                self::rediriger("utilisateur", "afficherFormulaireMiseAJour", ['login' => $_REQUEST["login"]]);
            }
            $utilisateur->setEmailAValider($_REQUEST['email']);
            $utilisateur->setNonce(MotDePasse::genererChaineAleatoire());
            VerificationEmail::envoiEmailValidation($utilisateur);
        }
        if(isset($_REQUEST['estAdmin']) && ConnexionUtilisateur::estAdministrateur()){
            $utilisateur->setEstAdmin(1);
        }
        $utilisateur->setNom($_REQUEST['nom']);
        $utilisateur->setPrenom($_REQUEST['prenom']);
        $utilisateur->setMdpHache(MotDePasse::hacher($_REQUEST['mdp']));
        (new UtilisateurRepository())->mettreAjour($utilisateur);
        MessageFlash::ajouter("success", "Utilisateur modifié");
        self::rediriger("utilisateur", "afficherDetail", ['login'=>$_REQUEST["login"]]);
    }

    public static function afficherFormulaireConnexion() : void {
        self::verifierDeconnexion();
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire de Connexion",
                'cheminCorpsVue' => 'utilisateur/formulaireConnexion.php']);
    }

    public static function connecter() : void {
        self::verifierDeconnexion();
        if(!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Login manquant.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        if(!isset($_REQUEST['mdp']) || $_REQUEST['mdp'] == "") {
            MessageFlash::ajouter("warning", "Mot de passe manquant.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Utilisateur inexistant.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        if(!MotDePasse::verifier($_REQUEST['mdp'], $utilisateur->getMdpHache())) {
            MessageFlash::ajouter("warning", "Mot de passe incorrect.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        if(!VerificationEmail::aValideEmail($utilisateur)) {
            MessageFlash::ajouter("warning", "Vous n'avez pas validé votre email.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        ConnexionUtilisateur::connecter($login);
        MessageFlash::ajouter("success", "Utilisateur connecté");
        self::rediriger("utilisateur", "afficherDetail", ['login'=>$login]);
    }

    public static function deconnecter() : void {
        self::verifierConnexion();
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter("success", "Utilisateur deconnecté");
        self::rediriger("question", "afficherListe");
    }

    public static function validerEmail() : void {
        if (!isset($_REQUEST['login']) || $_REQUEST['login'] == "") {
            MessageFlash::ajouter("warning", "Login manquant.");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['nonce']) || $_REQUEST['nonce'] == "") {
            MessageFlash::ajouter("warning", "Nonce manquant.");
            self::rediriger("question", "afficherListe");
        }
        if(!VerificationEmail::traiterEmailValidation($_REQUEST['login'],$_REQUEST['nonce'])) {
            MessageFlash::ajouter("warning", "Erreur dans la validation du mail.");
            self::rediriger("question", "afficherListe");
        }
        MessageFlash::ajouter('success', 'Adresse email validée');
        if(ConnexionUtilisateur::estConnecte()) {
            self::rediriger("utilisateur", "afficherDetail",
                ['login'=>ConnexionUtilisateur::getLoginUtilisateurConnecte()]);
        }
        self::rediriger("utilisateur", "afficherFormulaireConnexion");
    }

    public static function afficherFormulaireInscriptionCoAuteur() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition.");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }

        $idQuestion = $proposition->getIdQuestion();
        $idQuestionURL = rawurlencode($idQuestion);
        $idQuestionHTML = htmlspecialchars($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Détail Question $idQuestionHTML", 'url' => "controleurFrontal.php?controleur=question&action=afficherDetail&idQuestion={$idQuestionURL}"],
            ['title' => "Liste Propositions", 'url' => "controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion={$idQuestionURL}"],
            ['title' => "Formulaire Inscription CoAuteur", 'url' => "null"],
        ];

        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire d'inscription d'un Co-Auteur",
                'cheminCorpsVue' => 'utilisateur/formulaireInscriptionCoAuteur.php',
                'proposition' => $proposition,
                'breadcrumbs' => $breadcrumbs,
            ]);
    }

    public static function inscrireCoAuteur() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['idProposition']) || $_REQUEST['idProposition'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de proposition.");
            self::rediriger("question", "afficherListe");
        }
        $idProposition = $_REQUEST['idProposition'];
        $proposition = (new PropositionRepository())->recupererParClePrimaire([$idProposition]);
        if($proposition == null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estAuteur($idProposition)
            && !ConnexionUtilisateur::estCoAuteur($idProposition)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur de cette proposition");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        if(!isset($_REQUEST['loginCoAuteur']) || $_REQUEST['loginCoAuteur'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de Co-Auteur.");
            self::rediriger("proposition", "afficherFormulaireInscriptionCoAuteur", ['idProposition' => $idProposition]);
        }
        $loginCoAuteur = $_REQUEST['loginCoAuteur'];
        if($proposition->getLoginAuteur() == $loginCoAuteur || (new CoAuteurRepository())->estCoAuteurProposition($loginCoAuteur,$idProposition)) {
            MessageFlash::ajouter("warning", "Cet utilisateur est déjà auteur pour cette proposition.");
            self::rediriger("question", "afficherListe");
        }
        if(!(new ParticiperRepository())->estParticipantQuestion($loginCoAuteur,$proposition->getIdQuestion())) {
            MessageFlash::ajouter("warning", "Vous ne pouvez pas inscrire cet utilisateur.");
            self::rediriger("question", "afficherListe");
        }
        if(!VerificationEmail::aValideEmail((new UtilisateurRepository())->recupererParClePrimaire([$loginCoAuteur]))) {
            MessageFlash::ajouter("warning", "Cet utilisateur doit d'abord valider son email.");
            self::rediriger("question", "afficherListe");
        }
        $coAuteur = new CoAuteur($loginCoAuteur, $idProposition );
        $retour = (new CoAuteurRepository())->ajouter($coAuteur);
        if ($retour) {
            MessageFlash::ajouter("success", "Co-Auteur inscrit");
            self::rediriger("question", "afficherListe");
        } else {
            MessageFlash::ajouter('warning','Co-Auteur non inscrit');
            self::rediriger("question", "afficherListe");
        }
    }

    public static function afficherFormulaireInscriptionParticipant() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question.");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estOrganisateur($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas l'organisateur de cette question");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        $idQuestionHTML = htmlspecialchars($idQuestion);
        $breadcrumbs = [
            ['title' => 'Accueil', 'url' => 'controleurFrontal.php?controleur=question&action=afficherListe'],
            ['title' => "Formulaire Inscription Question $idQuestionHTML", 'url' => "null"]
        ];
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire d'inscription d'un Co-Auteur",
                'cheminCorpsVue' => 'utilisateur/formulaireInscriptionParticipant.php',
                'breadcrumbs' => $breadcrumbs,
                'idQuestion' => $idQuestion]);
    }

    public static function inscrireParticipant() : void {
        self::verifierConnexion();
        if(!isset($_REQUEST['idQuestion']) || $_REQUEST['idQuestion'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de question.");
            self::rediriger("question", "afficherListe");
        }
        $idQuestion = $_REQUEST['idQuestion'];
        $question = (new QuestionRepository())->recupererParClePrimaire([$idQuestion]);
        if($question == null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        if (!ConnexionUtilisateur::estAdministrateur() && !ConnexionUtilisateur::estOrganisateur($idQuestion)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas l'organisateur de cette question");
            self::rediriger("question", "afficherListe");
        }
        if(ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null) {
            MessageFlash::ajouter("warning", "Login incconu.");
            self::rediriger("question", "afficherListe");
        }
        if(!isset($_REQUEST['loginParticipant']) || $_REQUEST['loginParticipant'] == "") {
            MessageFlash::ajouter("warning", "Vous n'avez pas choisi de Participant.");
            self::rediriger("question", "afficherListe");
        }
        $loginParticipant = $_REQUEST['loginParticipant'];
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$loginParticipant]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Ce login ne correspond à aucun utilisateur.");
            self::rediriger("question", "afficherListe");
        }
        if($question->getLoginOrganisateur() == $loginParticipant) {
            MessageFlash::ajouter("warning", "Cet utilisateur est déjà organisateur pour cette question.");
            self::rediriger("question", "afficherListe");
        }
        if((new ParticiperRepository())->estParticipantQuestion($loginParticipant, $idQuestion)) {
            MessageFlash::ajouter("warning", "Cet utilisateur est déjà participant pour cette question.");
            self::rediriger("question", "afficherListe");
        }
        if(!VerificationEmail::aValideEmail($utilisateur)) {
            MessageFlash::ajouter("warning", "Cet utilisateur doit d'abord valider son email.");
            self::rediriger("question", "afficherListe");
        }
        $participant = new Participer($loginParticipant, $idQuestion);
        $retour = (new ParticiperRepository())->ajouter($participant);
        if ($retour) {
            VerificationEmail::envoiEmailQuestionMailjet((new UtilisateurRepository())->recupererParClePrimaire([$loginParticipant]), $question);
            MessageFlash::ajouter("success", "Participant inscrit");
            self::rediriger("question", "afficherListe");
        } else {
            MessageFlash::ajouter('warning','Participant non inscrit');
            self::rediriger("question", "afficherListe");
        }
    }

}