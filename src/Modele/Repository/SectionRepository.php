<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Section;

class SectionRepository extends AbstractRepository
{

    public function recupererParQuestion(int $idQuestion)
    {
        $nomDeTable = self::getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $sections = [];
        foreach ($pdoStatement as $section) {
            $sections[] = new SectionRepository()->construireDepuisTableauSQL($section);
        }
        return $sections;
    }

    protected function getNomTable(): string
    {
        return 'section';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idSection';
    }

    protected function getNomsColonnes(): array
    {
        return ["idSection", "idQuestion", "titreSection"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Section $objet */
        return [
            "idSectionTag" => $objet->getId(),
            "idQuestionTag" => $objet->getIdQuestion(),
            "titreSectionTag" => $objet->getTitreSection(),
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Section($objetFormatTableau['idSection'], $objetFormatTableau['idQuestion'],
            $objetFormatTableau['titreSection']);
    }
}