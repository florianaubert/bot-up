<?php

namespace App\Vote\Modele\DataObject;

class Section extends AbstractDataObject
{
    private ?int $idSection;

    private int $idQuestion;

    private string $titreSection;

    private string $commentaireSection;

    public function __construct(?int $idSection, int $idQuestion, string $titreSection, string $commentaireSection)
    {
        $this->idSection = $idSection;
        $this->idQuestion = $idQuestion;
        $this->titreSection = $titreSection;
        $this->commentaireSection = $commentaireSection;
    }

    public function getTitreSection(): string
    {
        return $this->titreSection;
    }

    public function setTitreSection(string $titreSection): void
    {
        $this->titreSection = $titreSection;
    }

    public function getIdQuestion(): int
    {
        return $this->idQuestion;
    }

    public function setIdQuestion(int $idQuestion): void
    {
        $this->idQuestion = $idQuestion;
    }

    public function getIdSection(): ?int
    {
        return $this->idSection;
    }

    public function setIdSection(?int $idSection): void
    {
        $this->idSection = $idSection;
    }

    public function setAttributAutoIncrement(?int $idSection): void {
        $this->setIdSection($idSection);
    }

    public function getCommentaireSection(): string
    {
        return $this->commentaireSection;
    }

    public function setCommentaireSection(string $commentaireSection): void
    {
        $this->commentaireSection = $commentaireSection;
    }
}