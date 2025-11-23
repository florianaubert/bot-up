<?php

namespace App\Vote\Modele\DataObject;

class Proposition extends AbstractDataObject {

    private ?int $idProposition;

    private int $idQuestion;

    private string $loginAuteur;

    public function __construct(?int $idProposition, int $idQuestion, string $loginAuteur)
    {
        $this->idProposition = $idProposition;
        $this->idQuestion = $idQuestion;
        $this->loginAuteur = $loginAuteur;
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

}