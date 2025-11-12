<?php

namespace App\Vote\Modele\Repository;

abstract class VoteRepository extends AbstractRepository
{

    public function aVote(int $idProposition, string $loginVotant) : bool {
        return $this->recupererParClePrimaire([$idProposition, $loginVotant])  != null;
    }

}