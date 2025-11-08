<?php

namespace App\Vote\Modele\DataObject;

class VoteMajoritaire extends AbstractDataObject {

    private int $idProposition;

    private int $idMention;

    private String $idVotant;

    public function __construct(int $idProposition, int $idMention, String $idVotant) {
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

    public function getIdVotant(): String
    {
        return $this->idVotant;
    }

    public function setIdVotant(String $idVotant): void
    {
        $this->idVotant = $idVotant;
    }

}