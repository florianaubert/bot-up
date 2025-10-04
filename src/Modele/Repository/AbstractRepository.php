<?php

namespace App\Vote\Modele\Repository;

abstract class AbstractRepository
{
    /**
     * @return AbstractDataObject[]
     */
    public function recuperer(): array
    {
        $sql = "SELECT * FROM :table";

        $pdoStatement = COnnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "table" =>  $this->getNomTable()
        ];

        $pdoStatement->execute($values);

        $listeUtilisateurs = array();
        foreach ($pdoStatement as $utilisateur) {
            $listeUtilisateurs[] = UtilisateurRepository::construireDepuisTableauSQL($utilisateur);
        }
        return $listeUtilisateurs;
    }

    protected abstract function getNomTable(): string;
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau) : AbstractDataObject;
}