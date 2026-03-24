<?php
require_once "Personnage.php";
class Guerrier extends Personnage {
    private int $force;

    public function __construct(string $nom, int $niveau = 1, int $pvMax = 120, int $force = 10) {
        parent::__construct($nom, "Guerrier", $niveau, $pvMax);
        if ($force < 1) {
            throw new Exception("La force doit être au moins 1.");
        }
        $this->force =$force;
    }

    public function getForce(): int
    {
        return $this->force;
    }

    public function calculerDegats(): int {
        return $this->force * 2 + $this->niveau * 3;
    }

    public function attaquer(): string {
        return "⚔️ " . $this->nom . " frappe avec son épée ! Dégâts : " . $this->calculerDegats();
    }

    public function getSpecialite(): string
    {
        return "Guerrier";
    }

    public function getDetails(): string {
        return " Force : " . $this->force;
    }


}
