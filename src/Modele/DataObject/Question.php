<?php

namespace App\Vote\Modele\DataObject;

use DateTime;

class Question extends AbstractDataObject
{
    private string $titre;
    private ?int $idQuestion;

    private string $commentaire;

    private DateTime $datePropositionDebut;
    private DateTime $datePropositionFin;
    private DateTime $dateVoteDebut;
    private DateTime $dateVoteFin;
    private String $typeScrutin;
    private bool $afficherClassement;

    private String $loginOrganisateur;
    private bool $prive;

    public function __construct(?int $idQuestion, string $titre, string $commentaire,
                                DateTime $datePropositionDebut, DateTime $datePropositionFin, DateTime $dateVoteDebut, DateTime $dateVoteFin,
                                String $typeScrutin, bool $afficherClassement, String $loginOrganisateur, bool $prive)
    {
        $this->titre = $titre;
        $this->idQuestion = $idQuestion;
        $this->commentaire = $commentaire;
        $this->datePropositionDebut = $datePropositionDebut;
        $this->datePropositionFin = $datePropositionFin;
        $this->dateVoteDebut = $dateVoteDebut;
        $this->dateVoteFin = $dateVoteFin;
        $this->typeScrutin = $typeScrutin;
        $this->afficherClassement = $afficherClassement;
        $this->loginOrganisateur = $loginOrganisateur;
        $this->prive = $prive;
    }

    public function getTitre(): string {
        return $this->titre;
    }
    public function setTitre(string $titre) {
        $this->titre = $titre;
    }
    public function getIdQuestion() : ?int {
        return $this->idQuestion;
    }
    public function setIdQuestion(int $idQuestion){
        $this->idQuestion=$idQuestion;
    }

    public function setAttributAutoIncrement(?int $idQuestion): void {
        $this->setIdQuestion($idQuestion);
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

    public function getTypeScrutin(): string
    {
        return $this->typeScrutin;
    }

    public function setTypeScrutin(string $typeScrutin): void
    {
        $this->typeScrutin = $typeScrutin;
    }

    public function getAfficherClassement(): bool
    {
        return $this->afficherClassement;
    }

    public function setAfficherClassement(bool $afficherClassement): void
    {
        $this->afficherClassement = $afficherClassement;
    }

    public function getLoginOrganisateur(): string
    {
        return $this->loginOrganisateur;
    }

    public function setLoginOrganisateur(string $loginOrganisateur): void
    {
        $this->loginOrganisateur = $loginOrganisateur;
    }

    public function isPrive(): bool {
        return $this->prive;
    }

    public function setPrive(bool $prive): void {
        $this->prive = $prive;
    }

}