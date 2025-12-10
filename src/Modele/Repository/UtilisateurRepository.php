<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\Utilisateur;
use App\Vote\Modele\DataObject\AbstractDataObject;
use DateTime;

class UtilisateurRepository extends AbstractRepository
{

    public function construireDepuisTableauSQL(array $objetFormatTableau) : Utilisateur {
        return new Utilisateur($objetFormatTableau['login'],
            $objetFormatTableau['nom'],
            $objetFormatTableau['prenom'],
            new DateTime($objetFormatTableau['dateNaissance']),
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
        return ["login", "nom", "prenom", "dateNaissance","mdpHache", "email", "emailAValider", "nonce", "estAdmin"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array {
        /** @var Utilisateur $objet */
        return [
            "loginTag" => $objet->getLogin(),
            "nomTag" => $objet->getNom(),
            "prenomTag" => $objet->getPrenom(),
            "dateNaissanceTag" => $objet->getDateNaissance()->format('Y-m-d'),
            "mdpHacheTag" => $objet->getMdpHache(),
            "emailTag" => $objet->getEmail(),
            "emailAValiderTag" => $objet->getEmailAValider(),
            "nonceTag" => $objet->getNonce(),
            "estAdminTag" => $objet->getEstAdmin() ? 1 : 0
        ];
    }

}