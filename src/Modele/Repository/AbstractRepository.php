<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Question;

abstract class AbstractRepository
{
    public function recupererParClePrimaire(string $clePrimaire): ?AbstractDataObject
    {
        $nomClePrimaire = $this->getNomClePrimaire();
        $nomDeTable = $this->getNomTable();
        $sql = "SELECT * from $nomDeTable WHERE $nomClePrimaire = :id";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "id" => $clePrimaire,
            //nomdutag => valeur, ...
        );
        // On donne les valeurs et on exécute la requête
        $pdoStatement->execute($values);

        // On récupère les résultats comme précédemment
        // Note: fetch() renvoie false si pas d'utilisateur correspondant
        $objetFormatTableau = $pdoStatement->fetch();

        return $objetFormatTableau ? $this->construireDepuisTableauSQL($objetFormatTableau) : null;
    }

    /**
     * @return AbstractDataObject[]
     */
    public function recuperer(): array
    {
        $nomDeTable = $this->getNomTable();
        $sql = "SELECT * FROM $nomDeTable";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $pdoStatement->execute();

        $listeObjets = array();
        foreach ($pdoStatement as $objet) {
            $listeObjets[] = $this->construireDepuisTableauSQL($objet);
        }
        return $listeObjets;
    }

    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau) : AbstractDataObject;
}