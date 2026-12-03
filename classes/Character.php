<?php

class Character
{
    public string $naam;
    private int $levens;
    private int $munten;

    public function __construct(string $naam = '', int $levens = 0, int $munten = 0)
    {
        $this->naam = $naam;
        $this->setLevens($levens);
        $this->munten = max(0, $munten);
    }

    public function getLevens(): int
    {
        return $this->levens;
    }

    public function setLevens(int $levens): void
    {
        $this->levens = max(0, $levens);
    }

    public function wijzigLevens(int $verschil): void
    {
        $this->setLevens($this->levens + $verschil);
    }

    public function getMunten(): int
    {
        return $this->munten;
    }

    public function wijzigMunten(int $verschil): void
    {
        $this->munten = max(0, $this->munten + $verschil);
    }

    public function beschrijf(): string
    {
        return "De character {$this->naam} heeft {$this->levens} levens en {$this->munten} munten.";
    }
}
