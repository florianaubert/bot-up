<?php

namespace App\Vote\Modele\DataObject;

class VoteMajoritaire extends AbstractDataObject {

    private int $idProposition;

    private int $idMention;

    private int $idVotant;

    public function __construct(int $idProposition, int $idMention, int $idVotant) {
        $this->idProposition = $idProposition;
        $this->idMention = $idMention;
        $this->idVotant = $idVotant;
    }

    public function getIdProposition(): int
    {
        return $this->idProposition;
    }

    public function setIdProposition(int $idProposition): void
    {
        $this->idProposition = $idProposition;
    }

    public function getIdMention(): int
    {
        return $this->idMention;
    }

    public function setIdMention(int $idMention): void
    {
        $this->idMention = $idMention;
    }

    public function getIdVotant(): int
    {
        return $this->idVotant;
    }

    public function setIdVotant(int $idVotant): void
    {
        $this->idVotant = $idVotant;
    }

}