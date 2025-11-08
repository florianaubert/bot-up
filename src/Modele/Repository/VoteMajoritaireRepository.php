<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Mention;
use App\Vote\Modele\DataObject\VoteMajoritaire;

class VoteMajoritaireRepository extends AbstractRepository {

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
            $mention = $this->recupererParClePrimaire($proposition['idMention']);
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
        $voteMajoritaire = [];
        foreach ($pdoStatement as $voteMajoritaire) {
            $idProposition = $voteMajoritaire['idProposition'];
            $voteMajoritaire[$idProposition] = $this->recupererParProposition($idProposition);
        }
        return $voteMajoritaire;
    }
}