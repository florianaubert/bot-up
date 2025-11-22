<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Section;
use PDO;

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
            $sections[] = (new SectionRepository())->construireDepuisTableauSQL($section);
        }
        return $sections;
    }

    protected function getNomTable(): string
    {
        return 'section';
    }

    protected function getNomClePrimaire(): array
    {
        return ['idSection'];
    }

    protected function getNomsColonnes(): array
    {
        return ["idSection", "idQuestion", "titreSection", "commentaireSection"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Section $objet */
        return [
            "idSectionTag" => $objet->getIdSection(),
            "idQuestionTag" => $objet->getIdQuestion(),
            "titreSectionTag" => $objet->getTitreSection(),
            "commentaireSectionTag" => $objet->getCommentaireSection(),
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Section($objetFormatTableau['idSection'], $objetFormatTableau['idQuestion'],
            $objetFormatTableau['titreSection'], $objetFormatTableau['commentaireSection']);
    }
}