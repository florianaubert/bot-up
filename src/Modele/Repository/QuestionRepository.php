<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\Repository\ConnexionBaseDeDonnees;
use DateTime;
use PDOException;

class QuestionRepository extends AbstractRepository
{

    protected function construireDepuisTableauSQL(array $objetFormatTableau) : Question {
        return new Question(
            $objetFormatTableau['idQuestion'],
            $objetFormatTableau['titre'],
            $objetFormatTableau["commentaire"],
            new DateTime($objetFormatTableau['datePropositionDebut']),
            new DateTime($objetFormatTableau['datePropositionFin']),
            new DateTime($objetFormatTableau['dateVoteDebut']),
            new DateTime($objetFormatTableau['dateVoteFin']),
            $objetFormatTableau['typeScrutin'],
            $objetFormatTableau['afficherClassement'],
            $objetFormatTableau['loginOrganisateur'],
            $objetFormatTableau['prive'],
        );
    }

    protected function getNomTable(): string
    {
        return 'question';
    }

    /**
     * retourne la liste des questions contenant tous les mots clés dans leurs titres
     * @param array $motsCles
     * @return array
     */
    public function recupererParMotsCles(array $motsCles)
    {
        $nomDeTable = (new QuestionRepository())->getNomTable();

        $conditions = [];
        $params = [];
        //cette boucle construit le tableau de conditions pour la requête
        foreach ($motsCles as $index => $mot) {
            $paramName = ':mot' . $index;
            $conditions[] = "titre LIKE $paramName";
            $params[$paramName] = '%' . $mot . '%';
        }

        //sépare toutes les conditions par des AND
        $where = implode(' AND ', $conditions);
        $sql = "SELECT * FROM $nomDeTable WHERE $where";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($params);
        $listeQuestions = array();
        foreach ($pdoStatement as $question) {
            $listeQuestions[] = $this->construireDepuisTableauSQL($question);
        }
        return $listeQuestions;
    }

    /**
     * @param string $mot
     * @return Question[]
     */
    public function recupererParMotCleExact(string $mot): array
    {
        $nomDeTable = $this->getNomTable();
        // Jointure avec la table motCle pour filtrer exactement
        $sql = "SELECT q.* FROM $nomDeTable q JOIN motCle m ON q.idQuestion = m.idQuestion WHERE m.mot = :motTag";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['motTag' => $mot]);

        $listeQuestions = [];
        foreach ($pdoStatement as $question) {
            $listeQuestions[] = $this->construireDepuisTableauSQL($question);
        }
        return $listeQuestions;
    }

    protected function getNomClePrimaire(): array
    {
        return ['idQuestion'];
    }

    protected function getNomsColonnes(): array
    {
        return [
            "idQuestion",
            "titre",
            "commentaire",
            "datePropositionDebut",
            "datePropositionFin",
            "dateVoteDebut",
            "dateVoteFin",
            "typeScrutin",
            "afficherClassement",
            "loginOrganisateur",
            "prive"
        ];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Question $objet */
        return [
            "idQuestionTag" => $objet->getIdQuestion(),
            "titreTag" => $objet->getTitre(),
            "commentaireTag" => $objet->getCommentaire(),
            "datePropositionDebutTag" => $objet->getDatePropositionDebut()->format('Y-m-d'),
            "datePropositionFinTag" => $objet->getDatePropositionFin()->format('Y-m-d'),
            "dateVoteDebutTag" => $objet->getDateVoteDebut()->format('Y-m-d'),
            "dateVoteFinTag" => $objet->getDateVoteFin()->format('Y-m-d'),
            "typeScrutinTag" => $objet->getTypeScrutin(),
            "afficherClassementTag" => $objet->getAfficherClassement() ? 1 : 0,
            "loginOrganisateurTag" => $objet->getLoginOrganisateur(),
            "priveTag" => $objet->isPrive() ? 1 : 0,
        ];
    }

    public function recupererParLoginOrganisateur(string $loginOrganisateur): array
    {
        $nomDeTable = (new QuestionRepository())->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE loginOrganisateur = :loginOrganisateurTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginOrganisateurTag' => $loginOrganisateur,
        ];
        $pdoStatement->execute($values);
        $questions = [];
        foreach ($pdoStatement as $proposition) {
            $questions[] = (new QuestionRepository())->construireDepuisTableauSQL($proposition);
        }
        return $questions;
    }
}