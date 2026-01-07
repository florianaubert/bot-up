<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Groupe;

class GroupeRepository extends AbstractRepository
{

    public function getNomTable():string
    {
        return 'groupe';
    }

    protected function getNomClePrimaire(): array
    {
        return ['nomGroupe','loginUtilisateur'];
    }

    protected function getNomsColonnes(): array
    {
        return ['nomGroupe','loginUtilisateur'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            'nomGroupeTag' => $objet->getNomGroupe(),
            'loginUtilisateurTag' => $objet->getLoginUtilisateur()
        ];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Groupe($objetFormatTableau['nomGroupe'], $objetFormatTableau['loginUtilisateur']);
    }

    /**
     * @param string $login
     * @return Groupe[]
     */
    public function recupererNomGroupeParLoginUtilisateur(string $login): array
    {
        $sql = "SELECT DISTINCT * FROM {$this->getNomTable()} WHERE loginUtilisateur = :loginTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['loginTag' => $login]);

        $groupes = [];
        foreach ($pdoStatement as $groupe) {
            $groupes[] = (new GroupeRepository())->construireDepuisTableauSQL($groupe);
        }
        return $groupes;
    }

    /**
     * @param string $nomGroupe
     * @return string[]
     */
    public function recupererLoginUtilisateurParNomGroupe(string $nomGroupe): array
    {
        $sql = "SELECT loginUtilisateur FROM {$this->getNomTable()} WHERE nomGroupe = :nomGroupeTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nomGroupeTag' => $nomGroupe]);

        $logins = [];
        foreach ($pdoStatement as $utilisateur) {
            $logins[] = $utilisateur['loginUtilisateur'];
        }
        return $logins;
    }

    public function supprimerParNomGroupe(string $nomGroupe): void
    {
        $sql = "DELETE FROM {$this->getNomTable()} WHERE nomGroupe = :nomGroupeTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nomGroupeTag' => $nomGroupe]);
    }
}