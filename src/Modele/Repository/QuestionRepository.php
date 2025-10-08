<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use PDOException;

class QuestionRepository extends AbstractRepository
{

    protected function construireDepuisTableauSQL(array $questionFormatTableau) : Question {
        return new Question($questionFormatTableau['idQuestion'], $questionFormatTableau['titre'], $questionFormatTableau['plan']);
    }

    /*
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

    protected function getNomClePrimaire(): string
    {
        return 'idQuestion';
    }

    protected function getNomsColonnes(): array
    {
        return ["idQuestion", "titre", "plan"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Question $objet */
        return array(
            "idQuestionTag" => $objet->getId(),
            "titreTag" => $objet->getTitre(),
            "planTag" => $objet->getPlan(),
        );
    }
}