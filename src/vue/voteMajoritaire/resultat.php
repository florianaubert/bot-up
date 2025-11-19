<?php
/**@var bool $afficherClassement*/
/**@var array $classement*/
/**@var array $mentions*/

use App\Vote\Modele\Repository\VoteMajoritaireRepository;

?>
<div class="box">
<?php if ($afficherClassement) {
    echo "<p class='title is-5'>Classement des propositions (Jugement majoritaire)</p>";
    echo "<table class='table is-striped' border='1' cellpadding='6' cellspacing='0' style='border-collapse: collapse; text-align: center;'>";
    echo "<tr><th class='titreTable'>Proposition</th><th class='titreTable'>Rang</th><th class='titreTable'>Médiane</th></tr>";
    $rang = 1;
    foreach ($classement as $indiceMention => $propositions) {
        if (empty($propositions)) continue;
        $propositionsNoms = array_keys($propositions);
        $nbProps = count($propositionsNoms);
        for ($i = 0; $i < $nbProps; $i++) {
            $nom1 = $propositionsNoms[$i];
            $votes1 = $propositions[$nom1];
            $mediane1 = (new VoteMajoritaireRepository())->medianeProposition($votes1, $mentions);
            if ($i > 0) {
                $nomPrec = $propositionsNoms[$i - 1];
                $votesPrec = $propositions[$nomPrec];
                $resultatComparaison = (new VoteMajoritaireRepository())->compareMediane($votes1, $votesPrec, $mentions);
                if ($resultatComparaison === 0) {
                    $rangAffiche = $rang - 1;
                } else {
                    $rangAffiche = $rang;
                }
            } else {
                $rangAffiche = $rang;
            }
            echo "<tr>";
            echo "<td class='valeurTable'>$nom1</td><td class='valeurTable'>$rangAffiche</td><td class='valeurTable'>$mediane1</td>";
            echo "</tr>";
            $rang++;
        }
    }
    echo "</table><br>";
} else {
    echo '<p class="title is-5">La Proposition Gagnante est : ';
    for ($i = 0; $i < sizeof($classement); $i++) {
        if (!empty($classement[$i])) {
            foreach ($classement[$i] as $proposition => $listeVotes) {
                echo $proposition;
                break 2;
            }
        }
    }
    echo '</p>';
}?>
</div>
