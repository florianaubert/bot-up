<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\VoteAustralien;
use DateTime;

class VoteAustralienRepository extends VoteRepository {

    protected function getNomTable(): string {
        return 'voteAustralien';
    }

    protected function getNomClePrimaire(): array {
        return ['idProposition', 'loginVotant'];
    }

    protected function getNomsColonnes(): array {
        return ['idProposition', 'loginVotant', 'vote'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array {
        /** @var VoteAustralien $objet */
        return [
            "idPropositionTag" => $objet->getIdProposition(),
            "loginVotantTag" => $objet->getLoginVotant(),
            "voteTag" => $objet->getVote(),
        ];
    }

    protected function construireDepuisTableauSQL(array $voteAustralienFormatTableau): AbstractDataObject {
        return new VoteAustralien($voteAustralienFormatTableau['idProposition'], $voteAustralienFormatTableau['loginVotant'], $voteAustralienFormatTableau['vote']);
    }

    public function recupererParQuestion(int $idQuestion): array {
        $sql = "SELECT loginVotant, vote, p.idProposition FROM proposition p JOIN voteAustralien v ON p.idProposition = v.idProposition 
                                          WHERE idQuestion = :idQuestionTag ORDER BY loginVotant, vote";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $votes = [];
        $index = -1;
        $lastLogin = null;
        foreach ($pdoStatement as $ligne) {
            if ($ligne['loginVotant'] !== $lastLogin) {
                $index++;
                $votes[$index] = [];
                $lastLogin = $ligne['loginVotant'];
            }
            if ($ligne['vote'] != 0) {
                $votes[$index][] = $ligne['idProposition'];
            }
        }
        return $votes;
    }

    public function aVotePourQuestion(int $idQuestion, string $loginVotant) : bool {
        $aVote = false;
        /** @var Proposition[] $propositions */
        $propositions = (new PropositionRepository())->recupererParIdQuestion($idQuestion);
        foreach($propositions as $proposition) {
            if($this->aVote($proposition->getIdProposition(), $loginVotant)) {
                $aVote = true;
            }
        }
        return $aVote;
    }

}