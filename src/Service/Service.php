<?php
namespace App\Vote\Service;

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\Repository\UtilisateurRepository;

class Service
{

    /**
     * retourne vrai si la première date passée en paramètre est après la deuxième date ou identique
     * @param ?string $datetime1
     * @param string $datetime2
     * @return bool
     */
    public static function comparerDates(?string $datetime1, string $datetime2): bool
    {
        if ($datetime1 == "") {
            $date1 = time();
        } else {
            $date1 = strtotime($datetime1);
        }
        $date2 = strtotime($datetime2);
        return $date1 >= $date2;
    }

    /**
     * test si un paramètre est absent du query string ou vaut null
     * @param string $parametre paramètre du query string que l'on souhaite tester
     * @return bool vrai si $parametre n'est pas dans le queryString ou qu'il est null
     */
    public static function absentDansQueryStringOuNul(string $parametre): bool
    {
        return !isset($_REQUEST[$parametre]) || $_REQUEST[$parametre] == null;
    }

    /**
     * test si un paramètre est présent dans le query string et sous la forme d'un tableau
     * @param string $parametre
     * @return bool
     */
    public static function presentDansQueryStringEtArray(string $parametre) : bool
    {
        return isset($_REQUEST[$parametre]) && is_array($_REQUEST[$parametre]);
    }

    /**
     * test si l'utilisateur connecté a un login qui n'est pas dans la base de données
     * @return bool vrai si le login de l'utilisateur connecté n'est pas dans la base de données
     * faux sinon
     */
    public static function aLoginInconnu(): bool
    {
        return (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) == null;
        // récupère l'utilisateur ayant le login de l'utilisateur connecté dans la base de données
        // retourne vrai si il n'y en a pas et donc si la valeur de retour est nulle
        // retourne faux sinon
    }

    /**
     * retourne un tableau de booléens où l'indice i est vrai si l'utilisateur connecté est organisateur de la question d'indice
     * i dans le tableau de questions passé en paramètre faux sinon
     * @param array $questions un tableau de questions
     * @return array un tableau de booléens
     */
    public static function estOrgaQuestion(array $questions): array
    {
        $estOrga = [];
        for ($i = 0; $i < sizeof($questions); $i++) {
            $estOrga[$i] = ConnexionUtilisateur::estOrganisateur($questions[$i]->getIdQuestion());
        }
        return $estOrga;
    }

    /**
     * retourne vrai si l'utilisateur connecté n'a pas pour login le login passé en paramètre et n'est pas administrateur
     * faux sinon
     * @param String $login
     * @return bool
     */
    public static function utilisateurConnecteNAPasLogin(String $login) : bool
    {
        return !ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login;
    }
}