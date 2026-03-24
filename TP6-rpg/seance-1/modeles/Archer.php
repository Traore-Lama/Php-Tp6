<?php
require_once "Personnage.php";

class Archer extends Personnage {
    private int $precision;
    private int $fleches;

    public function __construct(string $nom, int $niveau = 1, int $pvMax = 100, int $precision = 15, int $fleches = 20) {
        parent::__construct($nom, "Archer", $niveau, $pvMax);
        if ($precision < 1) {
            throw new Exception("La précision doit être au moins 1.");
        }
        if ($fleches < 0) {
            throw new Exception("Le nombre de flèches ne peut pas être négatif.");
        }
        $this->precision = $precision;
        $this->fleches   = $fleches;
    }

    public function getPrecision(): int
    {
        return $this->precision;
    }

    public function getFleches(): int
    {
        return $this->fleches;
    }

    public function tirerFleche(): string
    {
        if ($this->fleches <= 0) {
            return $this->nom . " n'a plus de flèches à tirer !";
        }
        $this->fleches--;
        return $this->nom . " tire une flèche ! Flèches restantes : " . $this->fleches;
    }

    public function calculerDegats(): int {
        return $this->precision * 3 + $this->niveau * 2;
    }

    public function attaquer(): string {
        if ($this->fleches <= 0) {
            return "❌ " . $this->nom . " n'a plus de flèches pour attaquer !";
        }
        $this->fleches--;
        return "🏹 " . $this->nom . " tire une flèche ! Dégâts : " . $this->calculerDegats()
            . " (reste : " . $this->fleches . " flèches)";
    }

    public function getSpecialite(): string
    {
        return "Archer";
    }

    public function getDetails(): string {
        return " Précision : " . $this->precision . " | Flèches : " . $this->fleches;
    }


}