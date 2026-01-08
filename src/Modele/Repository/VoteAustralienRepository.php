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

    public function recupererParVotant(int $idQuestion, String $login) : array {
        $sql = "SELECT vote, p.idProposition FROM proposition p JOIN voteAustralien v ON p.idProposition = v.idProposition WHERE idQuestion = :idQuestionTag AND loginVotant = :loginVotantTag ORDER BY vote";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            "idQuestionTag" => $idQuestion,
            "loginVotantTag" => $login,
        ];
        $pdoStatement->execute($values);
        $vote = [];
        foreach ($pdoStatement as $voteAustralien) {
            if ($voteAustralien['vote'] != 0) {
                $vote[] = $voteAustralien['idProposition'];
            }
        }
        return $vote;
    }

    public function recupererParQuestion(int $idQuestion): array {
        $sql = "SELECT DISTINCT loginVotant FROM proposition p JOIN voteAustralien v ON p.idProposition = v.idProposition WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $votes = [];
        foreach ($pdoStatement as $votant) {
            $loginVotant = $votant['loginVotant'];
            $votes[] = $this->recupererParVotant($idQuestion, $loginVotant);
        }
        return $votes;
    }

    /**
     * Retourne la proposition gagnante parmis les propositions encore en jeu
     * @param array $resultatVote
     * @return int
     */
    public function voteAustralien(array $resultatVote): int {
        $valeursVote = array_values(array_unique(array_merge(...$resultatVote)));  // Liste des candidats encore en course (A,B,C...)
        $nbElecteurs = count($resultatVote); // Nombre d'électeurs
        while (count($valeursVote) > 1) { // Tant qu'il reste plus d'un candidat
            $votes = array_fill_keys($valeursVote, 0);
            // On compte uniquement la première préférence valide de chaque électeur
            foreach ($resultatVote as $vote) {
                foreach ($vote as $pref) {
                    if (in_array($pref, $valeursVote)) {
                        $votes[$pref]++;
                        break;
                    }
                }
            }
            // Si un candidat dépasse la majorité -> gagnant
            $majorite = $nbElecteurs / 2;
            foreach ($votes as $cand => $nb) {
                if ($nb > $majorite) {
                    return $cand;
                }
            }
            $minVotes = min($votes);
            $elimines = array_keys($votes, $minVotes);
            // Cas simple : un seul candidat à éliminer
            if (count($elimines) === 1) {
                $candidats = array_diff($candidats, $elimines);
            }
            // Cas compliqué : égalité → départage par âge
            if (count($elimines) > 1) {
                $ageParCandidat = [];
                foreach ($elimines as $cand) {
                    $prop = (new PropositionRepository())->recupererParClePrimaire([$cand]);
                    $loginAuteur = $prop->getLoginAuteur();
                    $auteur = (new UtilisateurRepository())->recupererParClePrimaire([$loginAuteur]);
                    $dateNaissance = $auteur->getDateNaissance();
                    $ageParCandidat[$cand] = $dateNaissance;
                }
                $plusJeune = null;
                $candAEliminer = null;
                foreach ($ageParCandidat as $cand => $dob) {
                    if ($plusJeune === null || $dob > $plusJeune) {
                        $plusJeune = $dob;
                        $candAEliminer = $cand;
                    }
                }
                // On enlève uniquement le candidat le plus jeune
                $valeursVote = array_diff($valeursVote, [$candAEliminer]);
            }
        }
        $gagnant = reset($valeursVote);
        return $gagnant;
    }

    /**
     * Construit le classement complet selon le vote australien en fonction d'une question
     * @param array $resultatVote
     * @return array
     */
    public function classementAustralien(array $resultatVote): array {
        $classement = [];
        while (true) {
            $candidatsRestants = array_values(array_unique(array_merge(...$resultatVote))); // Liste des candidats encore présents dans au moins un bulletin
            if (empty($candidatsRestants)) break; // S'il n'y en a plus → fin
            $gagnant = $this->voteAustralien($resultatVote); // On récupère le gagnant actuel
            $classement[] = $gagnant;
            // On supprime le gagnant de toutes les préférences
            for ($i = 0; $i < count($resultatVote); $i++) {
                $nouvelleLigne = [];
                for ($j = 0; $j < count($resultatVote[$i]); $j++) {
                    if ($resultatVote[$i][$j] !== $gagnant) {
                        $nouvelleLigne[] = $resultatVote[$i][$j];
                    }
                }
                $resultatVote[$i] = $nouvelleLigne;
            }
        }
        return $classement;
    }

    /**
     * Produit un tableau final prêt à afficher avec le titre de la proposition et son rang
     * @param array $votes
     * @return array
     */
    public function tableauResultatClassement(array $votes) : array {
        $classement = $this->classementAustralien($votes);
        $lignes = [];
        for ($i = 0; $i < count($classement); $i++) {
            $lignes[] = [
                'proposition' => (new PropositionRepository())->recupererParClePrimaire([$classement[$i]])->getTitreProposition(),
                'rang' => $i + 1,
            ];
        }
        return $lignes;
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