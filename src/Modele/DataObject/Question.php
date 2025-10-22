<?php

namespace App\Vote\Modele\DataObject;

use DateTime;

class Question extends AbstractDataObject
{
    private string $titre;
    private ?int $id;

    private string $commentaire;

    private DateTime $datePropositionDebut;
    private DateTime $datePropositionFin;
    private DateTime $dateVoteDebut;
    private DateTime $dateVoteFin;

    public function __construct(?int $id, string $titre, string $commentaire,
        DateTime $datePropositionDebut, DateTime $datePropositionFin, DateTime $dateVoteDebut,  DateTime $dateVoteFin)
    {
        $this->titre = $titre;
        $this->id = $id;
        $this->commentaire = $commentaire;
        $this->datePropositionDebut = $datePropositionDebut;
        $this->datePropositionFin = $datePropositionFin;
        $this->dateVoteDebut = $dateVoteDebut;
        $this->dateVoteFin = $dateVoteFin;
    }

    public function getTitre(): string {
        return $this->titre;
    }
    public function setTitre(string $titre) {
        $this->titre = $titre;
    }
    public function getId() : ?int {
        return $this->id;
    }
    public function setId(int $id){
        $this->id=$id;
    }

    public function getCommentaire(): string
    {
        return $this->commentaire;
    }

    public function setCommentaire(string $commentaire): void
    {
        $this->commentaire = $commentaire;
    }

    public function getDateVoteFin(): DateTime
    {
        return $this->dateVoteFin;
    }

    public function setDateVoteFin(DateTime $dateVoteFin): void
    {
        $this->dateVoteFin = $dateVoteFin;
    }

    public function getDateVoteDebut(): DateTime
    {
        return $this->dateVoteDebut;
    }

    public function setDateVoteDebut(DateTime $dateVoteDebut): void
    {
        $this->dateVoteDebut = $dateVoteDebut;
    }

    public function getDatePropositionFin(): DateTime
    {
        return $this->datePropositionFin;
    }

    public function setDatePropositionFin(DateTime $datePropositionFin): void
    {
        $this->datePropositionFin = $datePropositionFin;
    }

    public function getDatePropositionDebut(): DateTime
    {
        return $this->datePropositionDebut;
    }

    public function setDatePropositionDebut(DateTime $datePropositionDebut): void
    {
        $this->datePropositionDebut = $datePropositionDebut;
    }
}