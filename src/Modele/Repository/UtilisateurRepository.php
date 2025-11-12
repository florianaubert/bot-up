<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\DataObject\AbstractDataObject;

class UtilisateurRepository extends AbstractRepository
{

    public function construireDepuisTableauSQL(array $objetFormatTableau) : Utilisateur {
        return new Utilisateur($objetFormatTableau['login'],
            $objetFormatTableau['nom'],
            $objetFormatTableau['prenom'],
            $objetFormatTableau['mdpHache'],
            $objetFormatTableau['email'],
            $objetFormatTableau['emailAValider'],
            $objetFormatTableau['nonce'],
            $objetFormatTableau['estAdmin']
        );
    }

    protected function getNomTable(): string
    {
        return 'utilisateur';
    }

    protected function getNomClePrimaire(): array
    {
        return ['login'];
    }

    /** @return string[] */
    protected function getNomsColonnes(): array {
        return ["login", "nom", "prenom", "mdpHache", "email", "emailAValider", "nonce", "estAdmin"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array {
        /** @var Utilisateur $objet */
        return [
            "loginTag" => $objet->getLogin(),
            "nomTag" => $objet->getNom(),
            "prenomTag" => $objet->getPrenom(),
            "mdpHacheTag" => $objet->getMdpHache(),
            "emailTag" => $objet->getEmail(),
            "emailAValiderTag" => $objet->getEmailAValider(),
            "nonceTag" => $objet->getNonce(),
            "estAdminTag" => $objet->getEstAdmin() ? 1 : 0
        ];
    }

}