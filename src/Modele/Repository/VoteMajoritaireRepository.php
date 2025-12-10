<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\VoteMajoritaire;

class VoteMajoritaireRepository extends VoteRepository {

    protected function getNomTable(): string {
        return 'voteMajoritaire';
    }

    protected function getNomClePrimaire(): array {
        return ['idProposition', 'idVotant'];
    }

    protected function getNomsColonnes(): array {
        return ['idProposition', 'idMention','idVotant'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array {
        /** @var VoteMajoritaire $objet */
        return [
            "idPropositionTag" => $objet->getIdProposition(),
            "idMentionTag" => $objet->getIdMention(),
            "idVotantTag" => $objet->getIdVotant(),
        ];
    }

    protected function construireDepuisTableauSQL(array $voteMajoritaireFormatTableau): VoteMajoritaire {
        return new VoteMajoritaire($voteMajoritaireFormatTableau['idProposition'], $voteMajoritaireFormatTableau['idMention'], $voteMajoritaireFormatTableau['idVotant']);
    }

    public function recupererParProposition(int $idProposition) : array {
        $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE idProposition = :idPropositionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idPropositionTag' => $idProposition,
        ];
        $pdoStatement->execute($values);
        $voteMajoritaire = [];
        foreach ($pdoStatement as $proposition) {
            $mention = (new MentionRepository())->recupererParClePrimaire([$proposition['idMention']]);
            $voteMajoritaire[] = $mention->getNomMention();
        }
        return $voteMajoritaire;
    }

    public function recupererParQuestion(int $idQuestion) : array {
        $sql = "SELECT * FROM voteMajoritaire v JOIN proposition p ON v.idProposition = p.idProposition WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $votes = [];
        foreach ($pdoStatement as $voteMajoritaire) {
            $idProposition = $voteMajoritaire['idProposition'];
            $votes[$idProposition] = $this->recupererParProposition($idProposition);
        }
        return $votes;
    }

    public function medianeProposition(array $votes, array $mentions) : String {
        $nbVote = count($votes);
        $pourcentageVote = 0;
        $i = 0;
        while ($pourcentageVote < 0.5) {
            $mentionMajoritaireVote = $mentions[$i];
            foreach ($votes as $vote) {
                if ($vote == $mentionMajoritaireVote) {
                    $pourcentageVote += 1 / $nbVote;
                }
            }
            $i += 1;
        }
        $medianeProposition = $mentions[$i - 1];
        return $medianeProposition;
    }

    public function trieParMediane(array $votes, array $mentions) {
        $trieParMediane = array_fill(0, count($mentions), []);
        foreach ($votes as $proposition => $listeVotes) {
            $medianeProposition = $this->medianeProposition($listeVotes, $mentions);
            for ($i = 0; $i < count($mentions); $i++) {
                if ($mentions[$i] == $medianeProposition) {
                    $trieParMediane[$i][$proposition] = $listeVotes;;
                }
            }
        }
        return $trieParMediane;
    }

    public function compareMediane (array $votes1, array $votes2, $mentions) {
        $pourcentagesCumulesVote1 = [];
        $pourcentagesCumulesVote2 = [];
        $pourcentageCumuleVote1 = 0;
        $pourcentageCumuleVote2 = 0;
        for ($i = 0; $i < count($mentions); $i++) {
            foreach ($votes1 as $vote1) {
                if ($vote1 == $mentions[$i]) {
                    $pourcentageCumuleVote1 += 1/count($votes1);
                }
            }
            $pourcentagesCumulesVote1[] = $pourcentageCumuleVote1;
            foreach ($votes2 as $vote2) {
                if ($vote2 == $mentions[$i]) {
                    $pourcentageCumuleVote2 += 1/count($votes2);
                }
            }
            $pourcentagesCumulesVote2[] = $pourcentageCumuleVote2;
        }
        for ($i = 0; $i < count($mentions); $i++) {
            if ($pourcentagesCumulesVote1[$i] > $pourcentagesCumulesVote2[$i] && $pourcentagesCumulesVote1[$i] >= 0.5) {
                return 1;
            } else if ($pourcentagesCumulesVote1[$i] < $pourcentagesCumulesVote2[$i] && $pourcentagesCumulesVote2[$i] >= 0.5) {
                return 2;
            }
        }
        for ($i = count($mentions) - 1; $i >= 0; $i--) {
            if ($pourcentagesCumulesVote1[$i] > $pourcentagesCumulesVote2[$i] && $pourcentagesCumulesVote1[$i] < 0.5) {
                return 1;
            } else if ($pourcentagesCumulesVote1[$i] < $pourcentagesCumulesVote2[$i] && $pourcentagesCumulesVote2[$i] < 0.5) {
                return 2;
            }
        }
        return 0;
    }

    public function echangerPositions(array $tableau, string $cle1, string $cle2): array {
        $nouveauTableau = [];
        foreach ($tableau as $proposition => $listeVotes) {
            if ($proposition == $cle1) {
                $nouveauTableau[$cle2] = $tableau[$cle2];
            } elseif ($proposition == $cle2) {
                $nouveauTableau[$cle1] = $tableau[$cle1];
            } else {
                $nouveauTableau[$proposition] = $listeVotes;
            }
        }
        return $nouveauTableau;
    }

    public function classement (array $votes, int $idQuestion) : array {
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);
        $trieParMention = $this->trieParMediane($votes, $mentions);
        for ($i = 0; $i < count($mentions); $i++) {
            $j = 0;
            foreach ($trieParMention[$i] as $proposition1 => $listeVotes1) {
                if ($j < count($trieParMention[$i]) - 1) {
                    foreach ($trieParMention[$i] as $proposition2 => $listeVotes2) {
                        if ($proposition1 != $proposition2) {
                            if ($this->compareMediane($listeVotes1, $listeVotes2, $mentions) == 2) {
                                $trieParMention[$i] = $this->echangerPositions($trieParMention[$i], $proposition1, $proposition2);
                            }
                        }
                    }
                }
                $j += 1;
            }

        }
        return $trieParMention;
    }

    public function tableauResultatClassement(array $votes, int $idQuestion) : array {
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);
        $classementParMention = $this->classement($votes, $idQuestion);
        $lignes = [];
        $rang = 1;
        foreach ($classementParMention as $indiceMention => $propositions) {
            if (empty($propositions)) continue;
            $nomsPropositions = array_keys($propositions);
            $nbProps = count($nomsPropositions);
            for ($i = 0; $i < $nbProps; $i++) {
                $nom1 = $nomsPropositions[$i];
                $votes1 = $propositions[$nom1];
                $mediane1 = $this->medianeProposition($votes1, $mentions);
                if ($i > 0) {
                    $nomPrec = $nomsPropositions[$i - 1];
                    $votesPrec = $propositions[$nomPrec];
                    $resultatComparaison = $this->compareMediane($votes1, $votesPrec, $mentions);

                    if ($resultatComparaison === 0) {
                        $rangAffiche = $rang - 1;
                    } else {
                        $rangAffiche = $rang;
                    }
                } else {
                    $rangAffiche = $rang;
                }
                $lignes[] = [
                    'proposition' => (new PropositionRepository())->recupererParClePrimaire([$nom1])->getTitreProposition(),
                    'rang' => $rangAffiche,
                    'mediane' => $mediane1,
                ];
                $rang++;
            }
        }
        return $lignes;
    }

}