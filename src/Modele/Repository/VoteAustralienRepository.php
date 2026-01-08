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
        $sql = "SELECT loginVotant, vote, p.idProposition FROM proposition p JOIN voteAustralien v ON p.idProposition = v.idProposition WHERE idQuestion = :idQuestionTag ORDER BY loginVotant, vote";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $votes = [];
        foreach ($pdoStatement as $ligne) {
            $loginVotant = $ligne['loginVotant'];
            if (!isset($votes[$loginVotant])) {
                $votes[$loginVotant] = [];
            }
            if ($ligne['vote'] != 0) {
                $votes[$loginVotant][] = $ligne['idProposition'];
            }
        }
        return $votes;
    }

    public function voteAustralien(array $resultatVote): int {
        $votesSansLogin = array_values($resultatVote);
        $valeursVote = array_values(array_unique(array_merge(...$votesSansLogin)));
        $nbElecteurs = count($resultatVote);
        while (count($valeursVote) > 1) {
            $votes = array_fill_keys($valeursVote, 0);
            foreach ($resultatVote as $vote) {
                foreach ($vote as $pref) {
                    if (in_array($pref, $valeursVote)) {
                        $votes[$pref]++;
                        break;
                    }
                }
            }
            $majorite = $nbElecteurs / 2;
            foreach ($votes as $cand => $nb) {
                if ($nb > $majorite) {
                    return $cand;
                }
            }
            $minVotes = min($votes);
            $elimines = array_keys($votes, $minVotes);
            if (count($elimines) > 1) {
                $refParCandidat = [];
                foreach ($resultatVote as $login => $preferences) {
                    $premierChoix = $preferences[0] ?? null;
                    if ($premierChoix && in_array($premierChoix, $elimines, true)) {
                        $dob = (new UtilisateurRepository())->recupererParClePrimaire([$login])->getDateNaissance();
                        if (!isset($refParCandidat[$premierChoix]) ||
                            $dob > $refParCandidat[$premierChoix]['date']) {
                            $refParCandidat[$premierChoix] = ['login' => $login, 'date'  => $dob];
                        }
                    }
                }
                $candidatAEliminer = null;
                $datePlusAncienne  = null;
                foreach ($refParCandidat as $cand => $info) {
                    if ($datePlusAncienne === null || $info['date'] > $datePlusAncienne) {
                        $datePlusAncienne = $info['date'];
                        $candidatAEliminer = $cand;
                    }
                }
                $elimines = [$candidatAEliminer];
            }
            $valeursVote = array_diff($valeursVote, $elimines);
        }
        $gagnant = reset($valeursVote);
        return $gagnant;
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