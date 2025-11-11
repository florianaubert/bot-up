<?php

namespace App\Vote\Modele\DataObject;

class Proposition extends AbstractDataObject {

    private ?int $id;

    private int $idQuestion;

    private string $loginAuteur;

    public function __construct(?int $id, int $idQuestion, string $loginAuteur)
    {
        $this->id = $id;
        $this->idQuestion = $idQuestion;
        $this->loginAuteur = $loginAuteur;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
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