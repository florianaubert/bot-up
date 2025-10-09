<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Question;
use PDOException;

abstract class AbstractRepository
{
    public function ajouter(AbstractDataObject $objet): bool
    {
        //try {
            $nomDeTable = $this->getNomTable();
            $tabColonnes = $this->getNomsColonnes();
            $nomColonnes = join(",", $tabColonnes);
            $valueColonnes = $tabColonnes;
            for ($i=0;$i<count($tabColonnes);$i++){
                $valueColonnes[$i] = ':'.$valueColonnes[$i].'Tag';
            }
            $valueColonnes = join(",", $valueColonnes);
            $sql = "INSERT INTO $nomDeTable ($nomColonnes) VALUES ($valueColonnes)";

            $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);


            $pdoStatement->execute($this->formatTableauSQL($objet));
            return true;
        /*} catch (PDOException $e) {
            return false;
        }*/
    }

    public function supprimerParLogin($valeurClePrimaire)
    {
        $sql = "DELETE FROM {$this->getNomTable()} WHERE {$this->getNomClePrimaire()} = :valeurClePrimaireTag;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "valeurClePrimaireTag" => $valeurClePrimaire,
        );
        $pdoStatement->execute($values);
    }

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

    /** @return string[] */
    protected abstract function getNomsColonnes(): array;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau) : AbstractDataObject;
}