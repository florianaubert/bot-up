<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\CoAuteur;

class CoAuteurRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'coAuteur';
    }

    protected function getNomClePrimaire(): array
    {
        return ['loginCoAuteur','idProposition'];
    }

    protected function getNomsColonnes(): array
    {
        return ['loginCoAuteur','idProposition'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            'loginCoAuteurTag' => $objet->getLoginCoAuteur(),
            'idPropositionTag' => $objet->getIdProposition()
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new CoAuteur($objetFormatTableau['loginCoAuteur'], $objetFormatTableau['idProposition']);
    }

    public function estCoAuteurProposition(string $loginCoAuteur, int $idProposition) : bool {
        $nomDeTable = (new CoAuteurRepository())->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE loginCoAuteur = :loginCoAuteurTag AND idProposition = :idPropositionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginCoAuteurTag' => $loginCoAuteur,
            'idPropositionTag' => $idProposition
        ];
        $pdoStatement->execute($values);
        return $pdoStatement->fetch() != null;
    }

    public function recupererParLoginCoAuteur(string $loginCoAuteur)
    {
        $nomDeTable = (new CoAuteurRepository())->getNomTable();
        $nomDeTableProposition = (new PropositionRepository())->getNomTable();
        $nomDeTableQuestion =  (new QuestionRepository())->getNomTable();
        $sql = "SELECT q.* FROM $nomDeTableQuestion q JOIN $nomDeTableProposition pr ON q.idQuestion = pr.idQuestion JOIN $nomDeTable p ON pr.idProposition = p.idProposition WHERE p.loginCoAuteur = :loginCoAuteurTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginCoAuteurTag' => $loginCoAuteur,
        ];
        $pdoStatement->execute($values);
        $questions = [];
        foreach ($pdoStatement as $question) {
            $questions[] = (new QuestionRepository())->construireDepuisTableauSQL($question);
        }
        return $questions;
    }
}