<?php

namespace App\Vote\Modele\DataObject;

class Proposition extends AbstractDataObject {

    private ?int $idProposition;

    private int $idQuestion;

    private string $loginAuteur;

    private string $titreProposition;

    public function __construct(?int $idProposition, int $idQuestion, string $loginAuteur, string $titreProposition)
    {
        $this->idProposition = $idProposition;
        $this->idQuestion = $idQuestion;
        $this->loginAuteur = $loginAuteur;
        $this->titreProposition = $titreProposition;
    }

    public function getIdProposition(): ?int
    {
        return $this->idProposition;
    }

    public function setIdProposition(?int $idProposition): void
    {
        $this->idProposition = $idProposition;
    }

    public function setAttributAutoIncrement(?int $idProposition): void {
        $this->setIdProposition($idProposition);
    }

    public function getIdQuestion(): int
    {
        return $this->idQuestion;
    }

    public function setIdQuestion(int $idQuestion): void
    {
        $this->idQuestion = $idQuestion;
    }

    public function getLoginAuteur(): string
    {
        return $this->loginAuteur;
    }

    public function setLoginAuteur(string $loginAuteur): void
    {
        $this->loginAuteur = $loginAuteur;
    }

    public function getTitreProposition(): string
    {
        return $this->titreProposition;
    }

    public function setTitreProposition(string $titreProposition): void
    {
        $this->titreProposition = $titreProposition;
    }
}