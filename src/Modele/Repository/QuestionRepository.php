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
        );
    }


    /*public static function mettreAJour(Question $question) : void {
        $sql = "UPDATE question SET commentaire = :com WHERE loginBaseDeDonnees = :id;";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            'com' =>
        );
        $pdoStatement->execute($values);
    }*/

    protected function getNomTable(): string
    {
        return 'question';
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
            ];
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Question $objet */
        return [
            "idQuestionTag" => $objet->getId(),
            "titreTag" => $objet->getTitre(),
            "commentaireTag" => $objet->getCommentaire(),
            "datePropositionDebutTag" => $objet->getDatePropositionDebut()->format('Y-m-d'),
            "datePropositionFinTag" => $objet->getDatePropositionFin()->format('Y-m-d'),
            "dateVoteDebutTag" => $objet->getDateVoteDebut()->format('Y-m-d'),
            "dateVoteFinTag" => $objet->getDateVoteFin()->format('Y-m-d'),
            "typeScrutinTag" => $objet->getTypeScrutin(),
            "afficherClassementTag" => $objet->getAfficherClassement() ? 1 : 0,
        ];
    }
}