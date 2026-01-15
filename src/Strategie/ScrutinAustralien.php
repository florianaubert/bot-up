<?php
namespace App\Vote\Strategie;

use App\Vote\Modele\Repository\PropositionRepository;
use App\Vote\Modele\Repository\UtilisateurRepository;

class ScrutinAustralien implements ScrutinStrategy {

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
    public function classement(array $resultatVote, int $idQuestion): array {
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
    public function tableauResultatClassement(array $votes, int $idQuestion) : array {
        $classement = $this->classement($votes, $idQuestion);
        $lignes = [];
        for ($i = 0; $i < count($classement); $i++) {
            $lignes[] = [
                'proposition' => (new PropositionRepository())->recupererParClePrimaire([$classement[$i]])->getTitreProposition(),
                'rang' => $i + 1,
            ];
        }
        return $lignes;
    }
}