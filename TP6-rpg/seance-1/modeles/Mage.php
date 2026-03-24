<?php

require_once "Personnage.php";
class Mage extends Personnage {
    private int $mana;
    private int $manaMax;

    public function __construct(string $nom, int $niveau = 1, int $pvMax = 80, int $manaMax = 100) {
        parent::__construct($nom, "Mage", $niveau, $pvMax);
        if ($manaMax < 1) {
            throw new Exception("Le mana max doit être au moins 1.");
        }
        $this->mana    = $manaMax;
        $this->manaMax = $manaMax;
    }

    public function getMana(): int
    {
        return $this->mana;
    }

    public function getManaMax(): int
    {
        return $this->manaMax;
    }

    public function calculerDegats(): int {
        return $this->mana * 1.5 + $this->niveau * 2;
    }

    public function attaquer(): string {
        return "🔮 " . $this->nom . " lance un sort ! Dégâts : " . $this->calculerDegats();
    }

    public function getSpecialite(): string
    {
        return "Mage";
    }

    public function getDetails(): string {
        return " Mana : " . $this->mana . "/" . $this->manaMax;
    }

}
