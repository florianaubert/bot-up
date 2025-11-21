<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Reponse;

class ReponseRepository extends AbstractRepository
{

    public function recupererParIdProposition(mixed $idProposition)
    {
        $nomDeTable = self::getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE idProposition = :idPropositionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idPropositionTag' => $idProposition,
        ];
        $pdoStatement->execute($values);
        $reponses = [];
        foreach ($pdoStatement as $section) {
            $reponses[] = (new ReponseRepository())->construireDepuisTableauSQL($section);
        }
        return $reponses;
    }

    protected function getNomTable(): string
    {
        return 'reponse';
    }


    protected function getNomClePrimaire(): array
    {
        return ["idSection", "idProposition"];
    }

    protected function getNomsColonnes(): array
    {
        return ["idSection", "idProposition", "texteReponse"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Reponse $objet */
        return [
            "idSectionTag" => $objet->getIdSection(),
            "idPropositionTag" => $objet->getIdProposition(),
            "texteReponseTag" => $objet->getTexteReponse(),
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Reponse(
          $objetFormatTableau['idSection'],
          $objetFormatTableau['idProposition'],
          $objetFormatTableau['texteReponse']
        );
    }
}