<?php

namespace App\Vote\Modele\Repository;

use App\Vote\Modele\DataObject\AbstractDataObject;
use App\Vote\Modele\DataObject\Mention;

class MentionRepository extends AbstractRepository {

    protected function construireDepuisTableauSQL(array $mentionFormatTableau) : Mention {
        return new Mention($mentionFormatTableau['idMention'], $mentionFormatTableau['nomMention'], $mentionFormatTableau['idQuestion'], $mentionFormatTableau['ordreMention']);
    }

    protected function getNomTable(): string {
        return 'mention';
    }

    protected function getNomClePrimaire(): array {
        return ['idMention'];
    }

    protected function getNomsColonnes(): array {
        return ['idMention', 'nomMention', 'idQuestion', 'ordreMention'];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array {
        /** @var Mention $objet */
        return [
            "idMentionTag" => $objet->getIdMention(),
            "nomMentionTag" => $objet->getNomMention(),
            "idQuestionTag" => $objet->getIdQuestion(),
            "ordreMentionTag" => $objet->getOrdreMention(),

        ];
    }

    public function recupererMentionParQuestionEnOrdre(int $idQuestion) : array {
        $sql = "SELECT nomMention FROM " . $this->getNomTable() . " WHERE idQuestion = :idQuestionTag ORDER BY ordreMention";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        $mentions = [];
        foreach ($pdoStatement as $mention) {
            $mentions[] = $mention['nomMention'];
        }
        return $mentions;
    }

    public function supprimerParQuestion(int $idQuestion) {
        $sql = "SELECT idMention FROM " . $this->getNomTable() . " WHERE idQuestion = :idQuestionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
        ];
        $pdoStatement->execute($values);
        foreach ($pdoStatement as $mention) {
            $this->supprimerParLogin([$mention['idMention']]);
        }
    }

    public function recupererIdMention(int $idQuestion, int $ordreMention) : ?Mention {
        $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE idQuestion = :idQuestionTag AND ordreMention = :ordreMentionTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'idQuestionTag' => $idQuestion,
            'ordreMentionTag' => $ordreMention,
        ];
        $pdoStatement->execute($values);
        $objetFormatTableau = $pdoStatement->fetch();
        return $objetFormatTableau ? $this->construireDepuisTableauSQL($objetFormatTableau) : null;
    }
}