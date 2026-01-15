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

    public function recupererParQuestion(int $idQuestion) : array {
        $sql = "SELECT v.idProposition, m.nomMention FROM voteMajoritaire v JOIN proposition p ON v.idProposition = p.idProposition JOIN mention m ON v.idMention = m.idMention WHERE p.idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $votes = [];
        foreach ($pdoStatement as $voteMajoritaire) {
            $idProposition = $voteMajoritaire['idProposition'];
            $votes[$idProposition][] = $voteMajoritaire['nomMention'];
        }
        return $votes;
    }

}