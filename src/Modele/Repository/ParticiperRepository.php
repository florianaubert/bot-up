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

    public function recupererParLoginParticipant(string $loginParticipant)
    {
        $nomDeTable = (new ParticiperRepository())->getNomTable();
        $nomTableQuestion = (new QuestionRepository())->getNomTable();
        $sql = "SELECT q.* FROM $nomTableQuestion q JOIN $nomDeTable p ON q.idQuestion = p.idQuestion WHERE p.loginParticipant = :loginParticipantTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginParticipantTag' => $loginParticipant,
        ];
        $pdoStatement->execute($values);
        $questions = [];
        foreach ($pdoStatement as $proposition) {
            $questions[] = (new QuestionRepository())->construireDepuisTableauSQL($proposition);
        }
        return $questions;
    }
}