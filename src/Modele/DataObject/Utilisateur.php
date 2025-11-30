<?php

namespace App\Vote\Modele\DataObject;

use DateTime;

class Utilisateur extends AbstractDataObject
{

    public function __construct(
        private string $login,
        private string $nom,
        private string $prenom,
        private DateTime $dateNaissance,
        private string $mdpHache,
        private String $email,
        private String $emailAValider,
        private String $nonce,
        private bool $estAdmin
    ) {
        $this->login = substr($login,0,64);
    }

    public function getLogin() : string
    {
        return $this->login;
    }

    public function setLogin(string $login): void
    {
        $this->login = substr($login,0,64);
    }

    public function getNom() : string {
        return $this->nom;
    }

    public function setNom(string $nom) {
        $this->nom = $nom;
    }

    public function getPrenom() : string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function getMdpHache(): string
    {
        return $this->mdpHache;
    }

    public function setMdpHache(string $mdpHache): void
    {
        $this->mdpHache = $mdpHache;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmailAValider(): string
    {
        return $this->emailAValider;
    }

    public function setEmailAValider(string $emailAValider): void
    {
        $this->emailAValider = $emailAValider;
    }

    public function getNonce(): string
    {
        return $this->nonce;
    }

    public function setNonce(string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function getEstAdmin(): bool
    {
        return $this->estAdmin;
    }

    public function setEstAdmin(bool $estAdmin): void
    {
        $this->estAdmin = $estAdmin;
    }

}