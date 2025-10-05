<?php

namespace App\Vote\Modele\DataObject;

class Question extends AbstractDataObject
{
    private string $titre;
    private string $plan;
    private string $id;

    // un getter
    public function getTitre(): string {
        return $this->titre;
    }
    // un setter
    public function setTitre(string $titre) {
        $this->titre = $titre;
    }
    public function getPlan() : string {
        return $this->plan;
    }
    public function setPlan(string $plan){
        $this->plan=$plan;
    }
    public function getId() : string {
        return $this->id;
    }
    public function setId(string $id){
        $this->id=substr($id,0,64);
    }

    // un constructeur
    public function __construct(string $id, string $titre, string $plan) {
        $this->plan = $plan;
        $this->titre = $titre;
        $this->id = substr($id,0,64);
    }

}