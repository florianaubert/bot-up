<?php

namespace App\Vote\Modele\DataObject;

class CoAuteur extends AbstractDataObject
{

    public function __construct(
        private string $loginCoAuteur,
        private int $idProposition
    ){}

    public function getLoginCoAuteur(): string
    {
        return $this->loginCoAuteur;
    }

    public function setLoginCoAuteur(string $loginCoAuteur): void
    {
        $this->loginCoAuteur = $loginCoAuteur;
    }

    public function getIdProposition(): int
    {
        return $this->idProposition;
    }

    public function setIdProposition(int $idProposition): void
    {
        $this->idProposition = $idProposition;
    }

}