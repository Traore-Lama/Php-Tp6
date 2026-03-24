<?php

abstract class Monstre {
    protected string $nom;
    protected int $ptsDevie;
    protected int $ptsDeVieMax;
    protected int $expDonnee;

    public function __construct(string $nom, int $ptsDevie, int $expDonnee) {
        $this->nom = $nom;
        $this->ptsDevie = $ptsDevie;
        $this->ptsDeVieMax = $ptsDevie;
        $this->expDonnee = $expDonnee;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPtsDevie(): int
    {
        return $this->ptsDevie;
    }

    public function getPtsDeVieMax(): int
    {
        return $this->ptsDeVieMax;
    }

    public function getExpDonnee(): int
    {
        return $this->expDonnee;
    }

    public function setPtsDevie(int $ptsDevie): Monstre
    {
        $this->ptsDevie = $ptsDevie;
        return $this;
    }

    public function estEnVie()   { return $this->ptsDevie > 0;}

    public function recevoirDegats($degats): string {
        if ($degats <= 0) return "Erreur : dégâts invalides.";
        $this->setPtsDevie($this->ptsDevie - $degats);
        if (!$this->estEnVie()) return $this->nom . " est hors combat !";
        return $this->nom . " reçoit " . $degats . " dégâts. PV : "
            . $this->ptsDevie . "/" . $this->ptsDeVieMax;
    }

    abstract public function calculerDegats(): int;
    abstract public function attaquer(): string;
    abstract public function getSpecialite(): string;
}