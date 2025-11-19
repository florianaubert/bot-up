<?php

namespace App\Vote\Lib;

use App\Vote\Modele\HTTP\Session;
use App\Vote\Modele\Repository\CoAuteurRepository;
use App\Vote\Modele\Repository\ParticiperRepository;
use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\QuestionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;

class ConnexionUtilisateur
{
    private static string $cleConnexion = "_utilisateurConnecte";

    public static function connecter(string $loginUtilisateur): void
    {
        Session::getInstance()->enregistrer(self::$cleConnexion, $loginUtilisateur);
    }

    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$cleConnexion);
    }

    public static function deconnecter(): void
    {
        Session::getInstance()->supprimer(self::$cleConnexion);
    }

    public static function getLoginUtilisateurConnecte(): ?string
    {
        return self::estConnecte() ?  Session::getInstance()->lire(self::$cleConnexion) : null;
    }

    public static function estUtilisateur($login): bool {
        return self::getLoginUtilisateurConnecte() == $login;
    }

    public static function estAdministrateur() : bool {
        return self::estConnecte() && (new UtilisateurRepository())->recupererParClePrimaire([self::getLoginUtilisateurConnecte()])->getEstAdmin();
    }

    public static function estOrganisateur(int $idQuestion) : bool {
        return self::estConnecte() && self::getLoginUtilisateurConnecte() == (new QuestionRepository())->recupererParClePrimaire([$idQuestion])->getLoginOrganisateur();
    }

    public static function estAuteur(int $idProposition) : bool {
        return self::estConnecte() && self::getLoginUtilisateurConnecte() == (new PropositionRepository())->recupererParClePrimaire([$idProposition])->getLoginAuteur();
    }

    public static function estCoAuteur(int $idProposition) : bool {
        return self::estConnecte() && (new CoAuteurRepository())->estCoAuteurProposition(self::getLoginUtilisateurConnecte(),$idProposition);
    }

    public static function estParticipant(int $idQuestion) : bool {
        return self::estConnecte() && (new ParticiperRepository())->estParticipantQuestion(self::getLoginUtilisateurConnecte(),$idQuestion);
    }

}