<?php

require_once "modeles/Guerrier.php";
require_once "modeles/Mage.php";
require_once "modeles/Archer.php";

try {
    //Test de la classe Guerrier avec sa méthode sePresenter()
    $guerrier = new Guerrier("Aragorn", 10, 150, 20);
    echo $guerrier->sePresenter() . "<br>";
    echo $guerrier->estEnVie() ? "En vie" : "KO";

    //Test de la classe Mage avec sa méthode sePresenter()
    $mage = new Mage("Gandalf", 20, 100, 200);
    echo "<br>" . $mage->sePresenter() . "<br>";
    echo $mage->estEnVie() ? "En vie" : "KO";

    //Test de la classe Archer avec sa méthode sePresenter()
    $archer = new Archer("Legolas", 15, 120, 25, 30);
    echo "<br>" . $archer->sePresenter() . "<br>";
    echo $archer->estEnVie() ? "En vie" : "KO";
    echo "<br>" . $archer->tirerFleche() . "<br>";

} catch (Exception $e) {
    echo "Erreur lors de la création du guerrier : " . $e->getMessage();
}
