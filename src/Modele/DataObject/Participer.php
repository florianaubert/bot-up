<?php

namespace App\Vote\Modele\DataObject;

class Participer extends AbstractDataObject
{

    public function __construct(
        private string $loginParticipant,
        private int $idQuestion
    ){}

    public function getLoginParticipant(): string
    {
        return $this->loginParticipant;
    }

    public function setLoginParticipant(string $loginParticipant): void
    {
        $this->loginParticipant = $loginParticipant;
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