<?php

namespace App\Vote\Modele\DataObject;

class Question extends AbstractDataObject
{
    private string $titre;
    private string $plan;
    private ?int $id;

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
    public function getId() : ?int {
        return $this->id;
    }
    public function setId(int $id){
        $this->id=$id;
    }

    // un constructeur
    public function __construct(?int $id, string $titre, string $plan) {
        $this->plan = $plan;
        $this->titre = $titre;
        $this->id = $id;
    }

}