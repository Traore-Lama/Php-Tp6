<?php
require_once 'modeles/Monstre.php';
class Gobelin extends Monstre {

    public function __construct() {
        parent::__construct("Gobelin", 30, 20);
    }

    public function calculerDegats(): int
    {
        return rand(5, 15);
    }

    public function attaquer(): string
    {
        return "🧌️ " . $this->nom . " frappe avec sa pelle ! Dégâts : " . $this->calculerDegats();
    }

    public function getSpecialite(): string
    {
        return "Gobelin";
    }
}