<?php

namespace App\Vote\Modele\DataObject;

class VoteAustralien extends AbstractDataObject {

    private int $idProposition;
    private String $loginVotant;
    private int $vote;

    /**
     * @param String $loginVotant
     */
    public function __construct(int $idProposition, string $loginVotant, int $vote) {
        $this->idProposition = $idProposition;
        $this->loginVotant = $loginVotant;
        $this->vote = $vote;
    }

    public function getIdProposition(): int
    {
        return $this->idProposition;
    }

    public function setIdProposition(int $idProposition): void
    {
        $this->idProposition = $idProposition;
    }

    public function getLoginVotant(): string
    {
        return $this->loginVotant;
    }

    public function setLoginVotant(string $loginVotant): void
    {
        $this->loginVotant = $loginVotant;
    }

    public function getVote(): int
    {
        return $this->vote;
    }

    public function setVote(int $vote): void
    {
        $this->vote = $vote;
    }


}