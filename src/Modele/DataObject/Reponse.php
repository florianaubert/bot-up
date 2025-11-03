<?php

namespace App\Vote\Modele\DataObject;

class Reponse extends AbstractDataObject
{
    private int $idSection;

    private int $idProposition;

    private string $texteReponse;

    public function __construct(int $idSection, int $idProposition, string $texteReponse)
    {
        $this->idSection = $idSection;
        $this->idProposition = $idProposition;
        $this->texteReponse = $texteReponse;
    }

    public function getIdSection(): int
    {
        return $this->idSection;
    }

    public function setIdSection(int $idSection): void
    {
        $this->idSection = $idSection;
    }

    public function getIdProposition(): int
    {
        return $this->idProposition;
    }

    public function setIdProposition(int $idProposition): void
    {
        $this->idProposition = $idProposition;
    }

    public function getTexteReponse(): string
    {
        return $this->texteReponse;
    }

    public function setTexteReponse(string $texteReponse): void
    {
        $this->texteReponse = $texteReponse;
    }
}