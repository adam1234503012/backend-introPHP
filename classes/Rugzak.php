<?php

class Rugzak
{
    private string $eigenaar;
    private array $voorwerpen = [];

    public function __construct(string $eigenaar)
    {
        $this->eigenaar = $eigenaar;
    }

    public function stopErin(string $voorwerp): void
    {
        $this->voorwerpen[] = $voorwerp;
    }

    public function haalEruit(): ?string
    {
        return array_pop($this->voorwerpen);
    }

    public function beschrijf(): string
    {
        if ($this->voorwerpen === []) {
            return "De rugzak van {$this->eigenaar} is leeg.";
        }

        $inhoud = implode(', ', $this->voorwerpen);

        return "In de rugzak van {$this->eigenaar} zit: {$inhoud}.";
    }
}
