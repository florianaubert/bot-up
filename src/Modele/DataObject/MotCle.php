<?php

namespace App\Vote\Modele\DataObject;

class MotCle extends AbstractDataObject
{
    private string $mot;

    private int $idQuestion;

    public function __construct(string $mot, int $idQuestion)
    {
        $this->mot = $mot;
        $this->idQuestion = $idQuestion;
    }

    public function getMot(): string
    {
        return $this->mot;
    }

    public function setMot(string $mot): void
    {
        $this->mot = $mot;
    }

    public function getIdQuestion(): int
    {
        return $this->idQuestion;
    }

    public function setIdQuestion(int $idQuestion): void
    {
        $this->idQuestion = $idQuestion;
    }

}