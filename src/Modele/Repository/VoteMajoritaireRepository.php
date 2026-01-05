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

    /**
     * Calcule la mention médiane d’une proposition à partir des votes reçus.
     * @param array $votes
     * @param array $mentions
     * @return String
     */
    public function medianeProposition(array $votes, array $mentions) : String {
        $nbVote = count($votes);
        $pourcentageVote = 0;
        $i = 0;
        // On cumule les votes depuis la meilleure mention jusqu’à dépasser 50 %
        while ($pourcentageVote <= 0.5) {
            $mentionMajoritaireVote = $mentions[$i];
            foreach ($votes as $vote) {
                if ($vote == $mentionMajoritaireVote) {
                    $pourcentageVote += 1 / $nbVote;
                }
            }
            $i += 1;
        }
        return $mentions[$i - 1];
    }

    /**
     * Regrouper les propositions par mention médiane, sans les ordonner entre elles.
     * @param array $votes
     * @param array $mentions
     * @return array
     */
    public function trieParMediane(array $votes, array $mentions) {
        $trieParMediane = array_fill(0, count($mentions), []); // Initialisation : un tableau par mention possible
        foreach ($votes as $proposition => $listeVotes) {
            $medianeProposition = $this->medianeProposition($listeVotes, $mentions); // Calcul de la médiane de la proposition
            // Placement de la proposition dans le groupe correspondant
            for ($i = 0; $i < count($mentions); $i++) {
                if ($mentions[$i] == $medianeProposition) {
                    $trieParMediane[$i][$proposition] = $listeVotes;
                }
            }
        }
        return $trieParMediane;
    }

    /**
     * Comparer deux propositions ayant la même médiane et retourne 0 si elles sont égales, 1 la première proposition gagne et 2 si c'est la deuxième
     * @param array $mentions
     * @param array $votes1
     * @param array $votes2
     * @param int $indiceMentionSuperieur
     * @param int $indiceMentionInferieur
     * @return int
     */
    public function compareMediane(array $mentions, array $votes1, array $votes2, int $indiceMentionSuperieur, int $indiceMentionInferieur): int
    {
        $nbMentions = count($mentions);
        // Cas de base : plus aucune mention à explorer
        if ($indiceMentionInferieur >= $nbMentions && $indiceMentionSuperieur <= 0) {
            return 0;
        } else if ($indiceMentionSuperieur < 0) {
            $indiceMentionSuperieur = -1;
        } else if ($indiceMentionInferieur == $nbMentions) {
            $indiceMentionInferieur = $nbMentions;
        }
        $sup1 = $sup2 = 0;
        $inf1 = $inf2 = 0;
        // Calcul des pourcentages au-dessus de la médiane
        for ($i = 0; $i < $indiceMentionSuperieur; $i++) {
            foreach ($votes1 as $vote1) {
                if ($vote1 == $mentions[$i]) {
                    $sup1 += 1/count($votes1);
                }
            }
            foreach ($votes2 as $vote2) {
                if ($vote2 == $mentions[$i]) {
                    $sup2 += 1/count($votes2);
                }
            }
        }
        // Calcul des pourcentages en dessous de la médiane
        for ($i = $indiceMentionInferieur + 1; $i < $nbMentions; $i++) {
            foreach ($votes1 as $vote1) {
                if ($vote1 == $mentions[$i]) {
                    $inf1 += 1/count($votes1);
                }
            }
            foreach ($votes2 as $vote2) {
                if ($vote2 == $mentions[$i]) {
                    $inf2 += 1/count($votes2);
                }
            }
        }
        // Règle JM : on compare les pires déséquilibres
        $max1 = max($sup1, $inf1);
        $max2 = max($sup2, $inf2);
        if ($max1 > $max2) {
            return ($inf1 == $max1) ? 2 : 1;
        }
        if ($max2 > $max1) {
            return ($inf2 == $max2) ? 1 : 2;
        }
        if ($inf1 != $inf2) {
            return ($inf1 > $inf2) ? 2 : 1;
        }
        // En cas d’égalité, on élargit la zone d’analyse récursivement
        if ($sup1 == $sup2 && $indiceMentionSuperieur >= 0) {
            return $this->compareMediane($mentions, $votes1, $votes2, $indiceMentionSuperieur - 1, $indiceMentionInferieur);
        }
        if ($inf1 == $inf2 && $indiceMentionInferieur < $nbMentions) {
            return $this->compareMediane($mentions, $votes1, $votes2, $indiceMentionSuperieur, $indiceMentionInferieur + 1);
        }
        return 0;
    }

    /**
     * Classe les propositions par mention médiane, puis pas jugement majoritaire, puis l'âge de l'auteur où le plus vieux gagne
     * @param array $votes
     * @param int $idQuestion
     * @return array
     */
    public function classement(array $votes, int $idQuestion) : array {
        $mentions = (new MentionRepository())->recupererMentionParQuestionEnOrdre($idQuestion);
        $trieParMention = $this->trieParMediane($votes, $mentions);
        for ($i = 0; $i < count($mentions); $i++) {
            if (count($trieParMention[$i]) <= 1) {
                continue;
            }
            // En cas d’égalité, on élargit la zone d’analyse récursivement
            uksort(
                $trieParMention[$i],
                function ($prop1, $prop2) use ($mentions, $i, $trieParMention) {
                    // Récupération des votes associés à chaque proposition
                    $votes1 = $trieParMention[$i][$prop1];
                    $votes2 = $trieParMention[$i][$prop2];
                    $res = $this->compareMediane($mentions, $votes1, $votes2, $i, $i);
                    // Traduction du résultat métier vers le format attendu par uksort :
                    // valeur < 0 : $prop1 avant $prop2
                    // valeur > 0 : $prop1 après $prop2
                    if ($res === 1) return -1;
                    if ($res === 2) return 1;
                    //En cas d'égalité on applique le critère de départage en fonction de l'âge de l'auteur
                    $p1 = (new PropositionRepository())->recupererParClePrimaire([$prop1]);
                    $p2 = (new PropositionRepository())->recupererParClePrimaire([$prop2]);
                    $auteur1 = (new UtilisateurRepository())->recupererParClePrimaire([$p1->getLoginAuteur()]);
                    $auteur2 = (new UtilisateurRepository())->recupererParClePrimaire([$p2->getLoginAuteur()]);
                    $age1 = $auteur1->getDateNaissance();
                    $age2 = $auteur2->getDateNaissance();
                    if ($age1 > $age2) {
                        return 1;
                    } elseif ($age1 < $age2) {
                        return -1;
                    } else {
                        return 0;
                    }
                }
            );
        }
        return $trieParMention;
    }

    /**
     * Produir un tableau final prêt à afficher avec le titre de la proposition, son rang, et sa médiane
     * @param array $votes
     * @param int $idQuestion
     * @return array
     */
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
                $lignes[] = [
                    'proposition' => (new PropositionRepository())->recupererParClePrimaire([$nom1])->getTitreProposition(),
                    'rang' => $i + 1,
                    'mediane' => $mediane1,
                ];
                $rang++;
            }
        }
        return $lignes;
    }

}