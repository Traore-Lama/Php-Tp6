<?php

require_once "modeles/Personnage.php";
require_once "modeles/Guerrier.php";
require_once "modeles/Archer.php";
require_once "modeles/Mage.php";

echo "<br>=== Exercice 3 — Classes abstraites ===<br><br>";

// Test : instanciation impossible
// $test = new Personnage("Test", 100);
// → Fatal error: Cannot instantiate abstract class Personnage
echo "new Personnage() → Fatal error (décommentez pour vérifier)<br><br>";

$equipe = [
    new Guerrier("Aragorn", 150, 25, 10),
    new Mage("Gandalf", 80, 100, 12),
    new Archer("Legolas", 100, 18, 30, 8),
];

foreach ($equipe as $membre) {
    echo $membre->sePresenter() . "<br>";
    echo "  Spécialité : " . $membre->getSpecialite() . "<br>";
    echo "  Détails : " . $membre->getDetails() . "<br>";
    echo "  " . $membre->attaquer() . "<br><br>";
}