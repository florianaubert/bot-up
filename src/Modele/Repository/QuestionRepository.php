<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use PDOException;

class QuestionRepository extends AbstractRepository
{

    protected function construireDepuisTableauSQL(array $questionFormatTableau) : Question {
        return new Question($questionFormatTableau['idQuestion'], $questionFormatTableau['titre'], $questionFormatTableau['plan'], $questionFormatTableau["commentaire"]);
    }


    /*public static function mettreAJour(Question $question) : void {
        $sql = "UPDATE question SET commentaire = :com WHERE loginBaseDeDonnees = :id;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'com' =>
        );
        $pdoStatement->execute($values);
    }*/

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
        return ["idQuestion", "titre", "plan", "commentaire"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Question $objet */
        return [
            "idQuestionTag" => $objet->getId(),
            "titreTag" => $objet->getTitre(),
            "planTag" => $objet->getPlan(),
            "commentaireTag" => $objet->getCommentaire()
        ];
    }
}