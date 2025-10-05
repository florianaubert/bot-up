<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use PDOException;

class QuestionRepository extends AbstractRepository
{

    public static function recupererQuestionParLogin(string $id) : ?Question {
        $sql = "SELECT * from question WHERE idQuestion = :id";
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

    public static function ajouter(Question $question) : bool {
        try {
            $sql = "INSERT INTO question (idQuestion, titre, plan) VALUES (:value1, :value2, :value3)";

            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

            $values = array(
                "value1" => $question->getId(),
                "value2" => $question->getTitre(),
                "value3" => $question->getPlan(),
            );

            $pdoStatement->execute($values);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    protected function construireDepuisTableauSQL(array $questionFormatTableau) : Question {
        return new Question($questionFormatTableau['idQuestion'], $questionFormatTableau['titre'], $questionFormatTableau['plan']);
    }
/*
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