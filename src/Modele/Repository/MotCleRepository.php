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
        return ['mot','idQuestion'];
    }

    protected function getNomsColonnes(): array
    {
        return ['mot','idQuestion'];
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
}