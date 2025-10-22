<?php

namespace App\Vote\Modele\DataObject;

class Section extends AbstractDataObject
{
    private ?int $id;

    private int $idQuestion;

    private string $titreSection;

    public function __construct(?int $id, int $idQuestion, string $titreSection)
    {
        $this->id = $id;
        $this->idQuestion = $idQuestion;
        $this->titreSection = $titreSection;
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }
}