<?php

namespace App\Vote\Modele\DataObject;

class Groupe extends AbstractDataObject
{

    public function __construct(
        private string $nomGroupe,
        private string $loginUtilisateur
    ) {
        $this->loginUtilisateur = substr($loginUtilisateur,0,64);
    }

    public function getLoginUtilisateur(): string
    {
        return $this->loginUtilisateur;
    }

    public function setLoginUtilisateur(string $loginUtilisateur): void
    {
        $this->loginUtilisateur = $loginUtilisateur;
    }

    public function getNomGroupe(): string
    {
        return $this->nomGroupe;
    }

    public function setNom(string $nomGroupe): void
    {
        $this->nomGroupe = $nomGroupe;
    }


}