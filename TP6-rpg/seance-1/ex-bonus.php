<?php

require_once 'modeles/Guerrier.php';
require_once 'modeles/Dragon.php';

function affrontement(Personnage $personnage, Monstre $monstre): void {
    echo "Combat entre " . $personnage->getNom() . " et " . $monstre->getSpecialite() . " !<br>";
    echo $personnage->attaquer() . "<br>";
    echo $monstre->recevoirDegats($personnage->calculerDegats()) . "<br>";
    if (!$monstre->estEnVie()) {
        echo $personnage->getNom() . " a vaincu le " . $monstre->getSpecialite() . " et gagne 1 niveau !<br>";
        $personnage->monterDeNiveau();
    } else {
        echo $monstre->getSpecialite() . " est toujours en vie. " . $personnage->getNom() . " doit se préparer pour le prochain round !<br>";
    }
    echo $monstre->attaquer() . "<br>";
    echo "Détails du personnage : " . $personnage->getDetails() . "<br>";
    echo "Détails du monstre : " . $monstre->getSpecialite() . "<br>";
}

echo "<h2>Affrontement entre un Guerrier et un Dragon</h2>";
$guerrier = new Guerrier("Arthas", 1, 120, 15);
$dragon = new Dragon();

affrontement($guerrier, $dragon);