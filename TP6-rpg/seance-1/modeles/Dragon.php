<?php
require_once 'modeles/Monstre.php';
class Dragon extends Monstre {

    public function __construct() {
        parent::__construct("Dragon", 200, 200);
    }

    public function calculerDegats(): int
    {
        return rand(50, 80);
    }

    public function attaquer(): string
    {
        return "🐉 " . $this->nom . " crache du feu ! Dégâts : " . $this->calculerDegats();
    }

    public function getSpecialite(): string
    {
        return "Dragon";
    }
}