<?php
namespace App\Vote\Strategie;

interface ScrutinStrategy {

    public function classement(array $resultatVote, int $idQuestion) : array;

    public function tableauResultatClassement(array $votes, int $idQuestion) : array;

}