<?php

namespace App\Vote\Controleur;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Lib\MessageFlash;
use App\Vote\Modele\DataObject\Groupe;
use App\Vote\Modele\Repository\GroupeRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;
use App\Vote\Service\Service;

class ControleurGroupe extends ControleurGenerique
{
    public static function afficherFormulaireCreationGroupe(): void
    {
        ControleurGenerique::verifierConnexion();
        ControleurGenerique::afficherVueGenerale([
            "titre" => "Création d'un groupe",
            "cheminCorpsVue" => "groupe/formulaireCreationGroupe.php"
        ]);
    }
    public static function creerGroupe(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('nomGroupe')) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::rediriger("utilisateur", "afficherFormulaireCreationGroupe");
        }
        $nomGroupe = $_REQUEST['nomGroupe'];
        if (!empty((new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe))) {
            MessageFlash::ajouter("warning", "Ce nom de groupe existe déjà.");
            self::rediriger("utilisateur", "afficherFormulaireCreationGroupe");
        }
        $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        $groupe = new Groupe($nomGroupe, $loginConnecte);
        $retour = (new GroupeRepository())->ajouter($groupe);

        if ($retour) {
            if (!Service::absentDansQueryStringOuNul('utilisateurs')) {
                $utilisateurs = $_REQUEST['utilisateurs'];
                $utilisateurs = explode(',', $utilisateurs);
                $count = 0;
                foreach ($utilisateurs as $loginUtilisateur) {
                    $loginUtilisateur = trim($loginUtilisateur);
                    if (empty($loginUtilisateur))
                        continue;

                    $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$loginUtilisateur]);
                    if ($utilisateur && $loginUtilisateur !== $loginConnecte) {
                        $groupe = new Groupe($nomGroupe, $loginUtilisateur);
                        (new GroupeRepository())->ajouter($groupe);
                        $count++;
                    }
                }
                if ($count > 0) {
                    $count++;
                    MessageFlash::ajouter("success", "Groupe créé avec $count autres membres.");
                } else {
                    MessageFlash::ajouter("success", "Groupe créé.");
                }
            } else {
                MessageFlash::ajouter("success", "Groupe créé");
            }
            self::redirigerVersDetailUtilisateur($loginConnecte);
        } else {
            MessageFlash::ajouter("warning", "Erreur lors de la création du groupe");
            self::rediriger("utilisateur", "afficherFormulaireCreationGroupe");
        }
    }

    private static function verifierMembre(string $nomGroupe): void
    {
        $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $membres = (new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe);
        if (!in_array($loginConnecte, $membres)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas membre de ce groupe.");
            self::redirigerVersDetailUtilisateur($loginConnecte);
        }
    }

    public static function afficherDetail(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('nomGroupe')) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        $nomGroupe = $_REQUEST['nomGroupe'];

        self::verifierMembre($nomGroupe);

        $membres = (new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe);

        if (empty($membres)) {
            MessageFlash::ajouter("warning", "Groupe introuvable.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }

        ControleurGenerique::afficherVueGenerale([
            "titre" => "Détail du groupe",
            "cheminCorpsVue" => "groupe/detail.php",
            "nomGroupe" => $nomGroupe,
            "membres" => $membres
        ]);
    }

    public static function afficherFormulaireMiseAJour(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('nomGroupe')) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        $nomGroupe = $_REQUEST['nomGroupe'];

        self::verifierMembre($nomGroupe);

        $membres = (new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe);

        if (empty($membres)) {
            MessageFlash::ajouter("warning", "Groupe introuvable.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }

        ControleurGenerique::afficherVueGenerale([
            "titre" => "Mise à jour du groupe",
            "cheminCorpsVue" => "groupe/formulaireMiseAJour.php",
            "nomGroupe" => $nomGroupe,
            "membres" => implode(", ", $membres)
        ]);
    }

    public static function mettreAJour(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('nomGroupe')) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        $nomGroupe = $_REQUEST['nomGroupe'];

        self::verifierMembre($nomGroupe);

        $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        $membresActuels = (new GroupeRepository())->recupererLoginUtilisateurParNomGroupe($nomGroupe);
        if (empty($membresActuels)) {
            MessageFlash::ajouter("warning", "Groupe introuvable.");
            self::redirigerVersDetailUtilisateur($loginConnecte);
        }

        (new GroupeRepository())->supprimerParNomGroupe($nomGroupe);

        if (!Service::absentDansQueryStringOuNul('utilisateurs')) {
            $utilisateurs = $_REQUEST['utilisateurs'];
            $utilisateurs = explode(',', $utilisateurs);
            $count = 0;
            foreach ($utilisateurs as $loginUtilisateur) {
                $loginUtilisateur = trim($loginUtilisateur);
                if (empty($loginUtilisateur))
                    continue;

                $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire([$loginUtilisateur]);
                if ($utilisateur) {
                    $groupe = new Groupe($nomGroupe, $loginUtilisateur);
                    (new GroupeRepository())->ajouter($groupe);
                    $count++;
                }
            }
            MessageFlash::ajouter("success", "Groupe mis à jour avec $count membres.");
        } else {
            MessageFlash::ajouter("success", "Groupe vidé de ses membres.");
        }
        self::rediriger("groupe", "afficherDetail", ["nomGroupe" => $nomGroupe]);
    }

    public static function supprimer(): void
    {
        ControleurGenerique::verifierConnexion();
        if (Service::absentDansQueryStringOuNul('nomGroupe')) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        }
        $nomGroupe = $_REQUEST['nomGroupe'];

        self::verifierMembre($nomGroupe);

        (new GroupeRepository())->supprimerParNomGroupe($nomGroupe);
        MessageFlash::ajouter("success", "Groupe supprimé.");
        self::redirigerVersDetailUtilisateur(ConnexionUtilisateur::getLoginUtilisateurConnecte());
    }
}