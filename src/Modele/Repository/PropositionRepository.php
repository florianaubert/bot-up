<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Proposition;

class PropositionRepository extends AbstractRepository {

    protected function construireDepuisTableauSQL(array $propositionFormatTableau) : Proposition {
        return new Proposition($propositionFormatTableau['idProposition']);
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
        return ["idProposition"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Proposition $objet */
        return [
            "idPropositionTag" => $objet->getId(),
        ];
    }

}

?>