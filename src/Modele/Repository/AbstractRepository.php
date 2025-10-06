<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;

abstract class AbstractRepository
{
    /**
     * @return AbstractDataObject[]
     */
    public function recuperer(): array
    {
        $nomDeTable = $this->getNomTable();
        $sql = "SELECT * FROM $nomDeTable";
        //$sql = "SELECT * FROM :table";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "table" =>  $this->getNomTable()
        ];

        $pdoStatement->execute();

        $listeQuestions = array();
        foreach ($pdoStatement as $question) {
            $listeQuestions[] = (new QuestionRepository())->construireDepuisTableauSQL($question);
        }
        return $listeQuestions;
    }

    protected abstract function getNomTable(): string;
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau) : AbstractDataObject;
}