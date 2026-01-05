<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Proposition;

class PropositionRepository extends AbstractRepository {

    protected function construireDepuisTableauSQL(array $propositionFormatTableau) : Proposition {
        return new Proposition($propositionFormatTableau['idProposition'], $propositionFormatTableau['idQuestion'],
            $propositionFormatTableau['loginAuteur'],$propositionFormatTableau['titreProposition']);
    }

    protected function getNomTable(): string
    {
        return 'proposition';
    }

    protected function getNomClePrimaire(): array
    {
        return ['idProposition'];
    }

    protected function getNomsColonnes(): array
    {
        return ["idProposition", "idQuestion", "loginAuteur", "titreProposition"];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Proposition $objet */
        return [
            "idPropositionTag" => $objet->getIdProposition(),
            "idQuestionTag" => $objet->getIdQuestion(),
            "loginAuteurTag" => $objet->getLoginAuteur(),
            "titrePropositionTag" => $objet->getTitreProposition(),
        ];
    }

    /**
     * @param int $idQuestion
     * @return array
     */
    public function recupererParIdQuestion(int $idQuestion): array
    {
        $nomDeTable = (new PropositionRepository())->getNomTable();
        $sql = "SELECT * FROM $nomDeTable WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $propositions = [];
        foreach ($pdoStatement as $proposition) {
            $propositions[] = (new PropositionRepository())->construireDepuisTableauSQL($proposition);
        }
        return $propositions;
    }

    public function recupererParClePrimaireEtIdQuestion(int $clePrimaire, int $idQuestion): array
    {
        $nomDeTable = (new PropositionRepository())->getNomTable();
        $nomsClesPrimaires = $this->getNomClePrimaire();
        $valeurWHERE = [];
        for($j = 0; $j < count($nomsClesPrimaires); $j++) {
            $valeurWHERE[$j] = $nomsClesPrimaires[$j] . "= :" . $nomsClesPrimaires[$j]. "Tag";
        }
        $finalValeurWHERE = join(' AND ', $valeurWHERE);
        $sql = "SELECT * FROM $nomDeTable WHERE $finalValeurWHERE AND idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idPropositionTag' => $clePrimaire,
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $propositions = [];
        foreach ($pdoStatement as $proposition) {
            $propositions[] = (new PropositionRepository())->construireDepuisTableauSQL($proposition);
        }
        return $propositions;
    }

    public function recupererIdQuestion(int $idProposition): int {
        $nomDeTable = (new PropositionRepository())->getNomTable();
        $sql = "SELECT idQuestion FROM $nomDeTable WHERE idProposition = :idPropositionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idPropositionTag' => $idProposition,
        ];
        $pdoStatement->execute($values);
        return $pdoStatement->fetchColumn();
    }

    public function recupererParLoginAuteur(string $loginAuteur)
    {
        $nomDeTable = (new PropositionRepository())->getNomTable();
        $nomDeTableQuestion =  (new QuestionRepository())->getNomTable();
        $sql = "SELECT q.* FROM $nomDeTableQuestion q JOIN $nomDeTable p ON q.idQuestion = p.idQuestion WHERE p.loginAuteur = :loginAuteurTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'loginAuteurTag' => $loginAuteur,
        ];
        $pdoStatement->execute($values);
        $questions = [];
        foreach ($pdoStatement as $question) {
            $questions[] = (new QuestionRepository())->construireDepuisTableauSQL($question);
        }
        return $questions;
    }
}

?>