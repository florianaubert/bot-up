<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\MotCle;

class MotCleRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'motCle';
    }

    protected function getNomClePrimaire(): array
    {
        return ['mot', 'idQuestion'];
    }

    protected function getNomsColonnes(): array
    {
        return ['mot', 'idQuestion'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var MotCle $objet */
        return [
            "motTag" => $objet->getMot(),
            "idQuestionTag" => $objet->getIdQuestion()
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new MotCle($objetFormatTableau['mot'], $objetFormatTableau['idQuestion']);
    }

    /**
     * @param int $idQuestion
     * @return MotCle[]
     */
    public function recupererParQuestion(int $idQuestion): array
    {
        $sql = "SELECT * FROM {$this->getNomTable()} WHERE idQuestion = :idQuestionTag ORDER BY mot";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["idQuestionTag" => $idQuestion]);

        $motsCles = [];
        foreach ($pdoStatement as $motCleFormatTableau) {
            $motsCles[] = $this->construireDepuisTableauSQL($motCleFormatTableau);
        }
        return $motsCles;
    }

    /**
     * @return string[]
     */
    public function recupererTousLesMotsUniques(): array
    {
        $sql = "SELECT DISTINCT mot FROM {$this->getNomTable()} ORDER BY mot";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute();

        $mots = [];
        foreach ($pdoStatement as $ligne) {
            $mots[] = $ligne['mot'];
        }
        return $mots;
    }
}