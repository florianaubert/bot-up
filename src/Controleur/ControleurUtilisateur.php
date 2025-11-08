<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Lib\MotDePasse;
use App\Vote\Lib\VerificationEmail;
use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\HTTP\Cookie;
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
            "emailAValider" => $tableauDonneesFormulaire['email'],
            "nonce" => MotDePasse::genererChaineAleatoire()
        ];
        return new UtilisateurRepository()->construireDepuisTableauSQL($infos);
    }

    public static function afficherDetail() : void {
        if (!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("question", "afficherListe");
        }
        $login = $_REQUEST['login'];
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$login]);
        if ($utilisateur == null) {
            MessageFlash::ajouter("warning", "Le login ne correspond à aucun utilisateur.");
            self::rediriger("question", "afficherListe");
        }
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Détails de l'utilisateur $login",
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
            && isset($_REQUEST['mdp'])
            && isset($_REQUEST['mdp2'])
            && isset($_REQUEST['email'])
        )) {
            MessageFlash::ajouter("warning", "Vous n'avez pas saisi toutes les informations nécessaires.");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        $login = $_REQUEST['login'];
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$login]);
        if($utilisateur != null) {
            MessageFlash::ajouter("warning", "Ce nom d'utilisateur est déjà utilisé.");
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
        $utilisateur = self::construireDepuisFormulaire($_REQUEST);
        $retour = new UtilisateurRepository()->ajouter($utilisateur);
        if ($retour) {
            VerificationEmail::envoiEmailValidation($utilisateur);
            MessageFlash::ajouter("success", "Utilisateur créé");
            self::rediriger("question", "afficherListe");
        } else {
            MessageFlash::ajouter('warning','Utilisateur non créé');
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
    }

    public static function supprimer() : void {
        if (ConnexionUtilisateur::getLoginUtilisateurConnecte() != $_REQUEST['login']) {
            MessageFlash::ajouter('danger','La suppression n\’est possible que pour l\’utilisateur connecté !');
            self:self::rediriger('question', 'afficherListe');
        }
        if (!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("question", "afficherListe");
        }
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$_REQUEST['login']]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Le login ne correspond à aucun utilisateur.");
            self::rediriger("question", "afficherListe");
        }
        /*if(!ConnexionUtilisateur::estAdministrateur()) {
            if($utilisateur->getLogin() != ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
                ControleurUtilisateur::afficherErreur("La suppression n’est possible que pour l’utilisateur connecté.");
                return;
            }
        }*/
        new UtilisateurRepository()->supprimerParLogin([$_REQUEST['login']]);
        if(ConnexionUtilisateur::estUtilisateur($_REQUEST['login'])){
            ConnexionUtilisateur::deconnecter();
        }
        MessageFlash::ajouter("success", "Utilisateur supprimé");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherFormulaireMiseAJour() : void {
        if (ConnexionUtilisateur::getLoginUtilisateurConnecte() != $_REQUEST['login']) {
            MessageFlash::ajouter('danger','La suppression n\’est possible que pour l\’utilisateur connecté !');
            self:self::rediriger('question', 'afficherListe');
        }
        if (!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("warning", "Vous n'avez saisi aucun login.");
            self::rediriger("question", "afficherListe");
        }
        $login = $_REQUEST['login'];
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Le login ne correspond à aucun utilisateur.");
            self::rediriger("question", "afficherListe");
        }
        /*if(!ConnexionUtilisateur::estAdministrateur()) {
            if ($utilisateur->getLogin() != ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
                ControleurUtilisateur::afficherErreur("La mise à jour n’est possible que pour l’utilisateur connecté.");
                return;
            }
        }*/
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire de mise à jour de l'utilisateur $login",
                'cheminCorpsVue' => 'utilisateur/formulaireMiseAJour.php',
                'utilisateur' => $utilisateur]);
    }

    public static function mettreAJour() : void {
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$_REQUEST['login']]);
        if(!$utilisateur) {
            MessageFlash::ajouter('warning','Utilisateur inexistant');
            self::rediriger("question", "afficherListe");
        }
        if (ConnexionUtilisateur::getLoginUtilisateurConnecte() != $_REQUEST['login']) {
            MessageFlash::ajouter('danger','La mise à jour n’est possible que pour l’utilisateur connecté');
            self::rediriger("question", "afficherListe");
        }
        foreach (["login", "nom", "prenom", "mdpAncien", "mdp", "mdp2"] as $champAttendu) {
            if(!isset($_REQUEST[$champAttendu])){
                MessageFlash::ajouter('warning','Données manquantes ');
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
        if ($_REQUEST['email'] != $utilisateur->getEmail() && !filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL)) {
            $utilisateur->setEmailAValider($_REQUEST['email']);
            $utilisateur->setNonce(MotDePasse::genererChaineAleatoire());
            VerificationEmail::envoiEmailValidation($utilisateur);
        }
        $utilisateur->setLogin($_REQUEST['login']);
        $utilisateur->setNom($_REQUEST['nom']);
        $utilisateur->setPrenom($_REQUEST['prenom']);
        $utilisateur->setMdpHache(MotDePasse::hacher($_REQUEST['mdp']));
        new UtilisateurRepository()->mettreAjour($utilisateur);
        MessageFlash::ajouter("success", "Utilisateur modifié");
        self::rediriger("question", "afficherListe");
    }

    public static function afficherFormulaireConnexion() : void {
        ControleurGenerique::afficherVue('vueGenerale.php',
            ["titre" => "Formulaire de Connexion",
                'cheminCorpsVue' => 'utilisateur/formulaireConnexion.php']);
    }

    public static function connecter() : void {
        if(!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("warning", "Login manquant.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        if(!isset($_REQUEST['mdp'])) {
            MessageFlash::ajouter("warning", "Mot de passe manquant.");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        $login = $_REQUEST['login'];
        /** @var Utilisateur $utilisateur */
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire([$login]);
        if($utilisateur == null) {
            MessageFlash::ajouter("warning", "Login incorrect.");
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
        self::rediriger("utilisateur", "afficherDetail", ['login'=>$_REQUEST['login']]);
    }

    public static function deconnecter() : void {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter("success", "Utilisateur deconnecté");
        self::rediriger("question", "afficherListe");
    }

    public static function validerEmail() : void {
        if (!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("warning", "Login manquant.");
            self::rediriger("question", "afficherListe");
        }
        if (!isset($_REQUEST['nonce'])) {
            MessageFlash::ajouter("warning", "Nonce manquant.");
            self::rediriger("question", "afficherListe");
        }
        if(!VerificationEmail::traiterEmailValidation($_REQUEST['login'],$_REQUEST['nonce'])) {
            MessageFlash::ajouter("warning", "Erreur dans la validation du mail.");
            self::rediriger("question", "afficherListe");
        }
        MessageFlash::ajouter('success', 'Adresse email validée');
        self::rediriger('question', 'afficherDetail');
    }

}