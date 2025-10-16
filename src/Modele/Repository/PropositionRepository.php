<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Proposition;

class PropositionRepository extends AbstractRepository {

    protected function construireDepuisTableauSQL(array $propositionFormatTableau) : Proposition {
        return new Proposition($propositionFormatTableau['idProposition'], $propositionFormatTableau['idQuestion'],
            $propositionFormatTableau['description']);
    }

    protected function getNomTable(): string
    {
        return 'proposition';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idProposition';
    }

    protected function getNomsColonnes(): array
    {
        return ["idProposition", "idQuestion", "description"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Proposition $objet */
        return [
            "idPropositionTag" => $objet->getId(),
            "idQuestionTag" => $objet->getIdQuestion(),
            "descriptionTag" => $objet->getDescription(),
        ];
    }

    /**
     * @param int $idQuestion
     * @return array
     */
    public function recupererParIdQuestion(int $idQuestion): array
    {
        $nomDeTable = new PropositionRepository()->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $propositions = [];
        foreach ($pdoStatement as $proposition) {
            $propositions[] = new PropositionRepository()->construireDepuisTableauSQL($proposition);
        }
        return $propositions;
    }

    public function recupererParClePrimaireEtIdQuestion(int $clePrimaire, int $idQuestion): array
    {
        $nomDeTable = new PropositionRepository()->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE {$this->getNomClePrimaire()} = :clePrimaireTag AND idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'clePrimaireTag' => $clePrimaire,
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $propositions = [];
        foreach ($pdoStatement as $proposition) {
            $propositions[] = new PropositionRepository()->construireDepuisTableauSQL($proposition);
        }
        return $propositions;
    }

}

?>