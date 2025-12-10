<?php

namespace App\Vote\Modele\DataObject;

class Mention extends AbstractDataObject {

    private ?int $idMention;

    private String $nomMention;

    private int $idQuestion;

    private int $OrdreMention;

    /**
     * @param int|null $idMention
     */
    public function __construct(?int $idMention, string $nomMention, int $idQuestion, int $ordreMention) {
        $this->idMention = $idMention;
        $this->nomMention = $nomMention;
        $this->idQuestion = $idQuestion;
        $this->OrdreMention = $ordreMention;
    }

    public function getIdMention(): ?int
    {
        return $this->idMention;
    }

    public function setIdMention(?int $idMention): void
    {
        $this->idMention = $idMention;
    }

    public function setAttributAutoIncrement(?int $idMention): void {
        $this->setIdMention($idMention);
    }

    public function getNomMention(): string
    {
        return $this->nomMention;
    }

    public function setNomMention(string $nomMention): void
    {
        $this->nomMention = $nomMention;
    }

    public function getIdQuestion(): int
    {
        return $this->idQuestion;
    }

    public function setIdQuestion(int $idQuestion): void
    {
        $this->idQuestion = $idQuestion;
    }

    public function getOrdreMention(): int
    {
        return $this->OrdreMention;
    }

    public function setOrdreMention(int $OrdreMention): void
    {
        $this->OrdreMention = $OrdreMention;
    }


}