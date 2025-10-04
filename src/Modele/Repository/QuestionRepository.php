<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\Question;
use ConnexionBaseDeDonnees;

class QuestionRepository
{

    public static function recupererQuestionParLogin(string $id) : ?Question {
        $sql = "SELECT * from question WHERE loginBaseDeDonnees = :id";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "id" => $id,
            //nomdutag => valeur, ...
        );
        // On donne les valeurs et on exécute la requête
        $pdoStatement->execute($values);

        // On récupère les résultats comme précédemment
        // Note: fetch() renvoie false si pas d'utilisateur correspondant
        $utilisateurFormatTableau = $pdoStatement->fetch();

        return $utilisateurFormatTableau ? (new QuestionRepository())->construireDepuisTableauSQL($utilisateurFormatTableau):null;
    }
/**
    public static function ajouter(Utilisateur $utilisateur) : bool {
        try {
            $sql = "INSERT INTO question (loginBaseDeDonnees, nomBaseDeDonnees, prenomBaseDeDonnees) VALUES (:value1, :value2, :value3)";

            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

            $values = array(
                "value1" => $utilisateur->getLogin(),
                "value2" => $utilisateur->getNom(),
                "value3" => $utilisateur->getPrenom(),
            );

            $pdoStatement->execute($values);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    protected function construireDepuisTableauSQL(array $utilisateurFormatTableau) : Utilisateur {
        return new Utilisateur($utilisateurFormatTableau['loginBaseDeDonnees'], $utilisateurFormatTableau['nomBaseDeDonnees'], $utilisateurFormatTableau['prenomBaseDeDonnees']);
    }

    public static function supprimerParLogin($login) {
        $sql = "DELETE FROM utilisateur WHERE loginBaseDeDonnees = :login;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "login" => $login,
        );
        $pdoStatement->execute($values);
    }

    public static function mettreAJour(Utilisateur $utilisateur) : int {
        $sql = "UPDATE utilisateur SET nomBaseDeDonnees = :nom, prenomBaseDeDonnees = :prenom WHERE loginBaseDeDonnees = :id;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'nom' => $utilisateur->getNom(),
            'prenom' => $utilisateur->getPrenom(),
            'id' => $utilisateur->getLogin(),
        );
        $pdoStatement->execute($values);
        return $pdoStatement->rowCount();
    }
*/
    protected function getNomTable(): string
    {
        return 'question';
    }
}