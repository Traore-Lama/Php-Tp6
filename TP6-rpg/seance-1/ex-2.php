<?php

require_once "modeles/Guerrier.php";
require_once "modeles/Archer.php";
require_once "modeles/Mage.php";

function simulerCombat($equipe) {
    echo "=== Combat d'équipe ===<br>";

    $degatsTotal = 0;
    $guerriers = 0;
    $mages = 0;
    $archers = 0;

    foreach ($equipe as $membre) {
        echo $membre->attaquer() . "<br>";
        $degatsTotal += $membre->calculerDegats();

        if ($membre instanceof Guerrier) $guerriers++;
        elseif ($membre instanceof Mage) $mages++;
        elseif ($membre instanceof Archer) $archers++;
    }

    echo "<br>Dégâts totaux de l'équipe : " . $degatsTotal . "<br>";
    echo "Composition : " . $guerriers . " guerrier(s), "
        . $mages . " mage(s), " . $archers . " archer(s)<br>";
}


echo "=== Exercice 2 — Polymorphisme ===<br><br>";

$equipe = [
    new Guerrier("Thorin", 3, 120, 15),
    new Mage("Gandalf", 5, 80, 150),
    new Archer("Legolas", 4, 100, 20, 30)
];

simulerCombat($equipe);