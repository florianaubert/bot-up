<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Participer;

class ParticiperRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'participer';
    }

    protected function getNomClePrimaire(): array
    {
        return ['loginParticipant','idQuestion'];
    }

    protected function getNomsColonnes(): array
    {
        return ['loginParticipant','idQuestion'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            'loginParticipantTag' => $objet->getLoginParticipant(),
            'idQuestionTag' => $objet->getIdQuestion()
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Participer($objetFormatTableau['loginParticipant'], $objetFormatTableau['idQuestion']);
    }

    public function estParticipantQuestion(string $loginParticipant, int $idQuestion) : bool {
        $nomDeTable = (new ParticiperRepository())->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE loginParticipant = :loginParticipantTag AND idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginParticipantTag' => $loginParticipant,
            'idQuestionTag' => $idQuestion
        ];
        $pdoStatement->execute($values);
        return $pdoStatement->fetch() != null;
    }
}