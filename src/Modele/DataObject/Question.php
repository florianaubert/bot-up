<?php

namespace App\Vote\Modele\DataObject;

class Question extends AbstractDataObject
{
    private string $nom;
    private string $prenom;
    private string $login;

    // un getter
    public function getNom(): string {
        return $this->nom;
    }
    // un setter
    public function setNom(string $nom) {
        $this->nom = $nom;
    }
    public function getPrenom() : string {
        return $this->prenom;
    }
    public function setPrenom(string $prenom){
        $this->prenom=$prenom;
    }
    public function getLogin() : string {
        return $this->login;
    }
    public function setLogin(string $login){
        $this->login=substr($login,0,64);
    }

    // un constructeur
    public function __construct(string $login, string $nom, string $prenom) {
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->login = substr($login,0,64);
    }

}