# TP6 — POO Avancée en PHP
**Séance 1 | BTS SIO – Bloc 2**

**Durée :** 1h45
**Notions abordées :** héritage, `extends`, `parent::`, `protected`, polymorphisme, redéfinition de méthodes, `instanceof`, classes abstraites

> ⚠️ **Prérequis :** avoir réalisé le TP5 (classes `Personnage`, `Sort`, `Inventaire`, `Guilde`). Récupérez votre classe `Personnage` du TP5 — on va la faire évoluer.

---

## Contexte général

Votre jeu RPG évolue. Jusqu'ici, tous les personnages étaient identiques : même façon de combattre, même caractéristiques. Aujourd'hui, on introduit les **spécialisations** : Guerrier, Mage et Archer. Chaque type a ses propres caractéristiques et sa propre façon d'attaquer.

---

## Exercice 1 — Héritage : spécialiser les personnages *(40 min)*

### Contexte

On veut créer trois types de personnages qui partagent une base commune (nom, PV, niveau) mais ajoutent chacun une caractéristique propre.

### Préparation

Avant de coder, modifiez votre classe `Personnage` du TP5 :
- Passez les propriétés `$nom`, `$pointsDeVie`, `$pointsDeVieMax` et `$niveau` de `private` à `protected`
- Gardez les getters et setters existants

### Consignes

**1.1** Créez une classe `Guerrier` qui hérite de `Personnage` avec :
- Une propriété `private $force` (entier)
- Un constructeur qui prend `$nom`, `$pointsDeVie`, `$force` et `$niveau` (optionnel, défaut 1)
- Le constructeur appelle `parent::__construct()` puis initialise `$force`
- Un getter `getForce()`
- Une redéfinition de `sePresenter()` qui ajoute la force :
  `"[Guerrier] Aragorn — Niveau 10 — PV : 150/150 — Force : 25"`

**1.2** Créez une classe `Mage` qui hérite de `Personnage` avec :
- Deux propriétés : `private $mana` et `private $manaMax`
- Un constructeur approprié (le constructeur initialise `$mana` = `$manaMax`)
- Des getters `getMana()` et `getManaMax()`
- Une redéfinition de `sePresenter()` qui ajoute la mana :
  `"[Mage] Gandalf — Niveau 12 — PV : 80/80 — Mana : 100/100"`

**1.3** Créez une classe `Archer` qui hérite de `Personnage` avec :
- Deux propriétés : `private $precision` (entier) et `private $fleches` (entier)
- Un constructeur approprié
- Des getters `getPrecision()` et `getFleches()`
- Une méthode `tirerFleche()` qui décrémente `$fleches` et retourne un message (ou un message d'erreur si plus de flèches)
- Une redéfinition de `sePresenter()` qui ajoute précision et flèches

**1.4** Testez votre code :

```php
$aragorn = new Guerrier("Aragorn", 150, 25, 10);
$gandalf = new Mage("Gandalf", 80, 100, 12);
$legolas = new Archer("Legolas", 100, 18, 30, 8);

echo $aragorn->sePresenter() . "\n";
echo $gandalf->sePresenter() . "\n";
echo $legolas->sePresenter() . "\n";

// Tester que les méthodes héritées fonctionnent
echo $aragorn->estEnVie() ? "En vie" : "KO";
```

### Critères de réussite

- [ ] Chaque classe utilise `extends Personnage`
- [ ] Le constructeur appelle `parent::__construct()`
- [ ] Les propriétés de `Personnage` sont en `protected`
- [ ] `sePresenter()` est redéfinie dans chaque sous-classe
- [ ] Les méthodes héritées (`estEnVie()`, `soigner()`) fonctionnent sans modification

---

## Exercice 2 — Polymorphisme du combat *(40 min)*

### Contexte

Chaque type de personnage combat différemment. On va implémenter un système d'attaque polymorphe et un simulateur de combat en équipe.

### Consignes

**2.1** Ajoutez une méthode `calculerDegats()` dans chaque classe :

| Classe | Formule des dégâts |
|---|---|
| `Personnage` | `return 5;` (dégâts de base, valeur par défaut) |
| `Guerrier` | `force × 2 + niveau × 3` |
| `Mage` | `mana × 1.5 + niveau × 2` (la mana n'est PAS consommée) |
| `Archer` | `precision × 3 + niveau × 2` |

**2.2** Ajoutez une méthode `attaquer()` dans chaque classe :
- `Personnage` : retourne `"NOM attaque ! Dégâts : X"`
- `Guerrier` : retourne `"⚔️ NOM frappe avec son épée ! Dégâts : X"`
- `Mage` : retourne `"🔮 NOM lance un sort ! Dégâts : X"`
- `Archer` : retourne `"🏹 NOM tire une flèche ! Dégâts : X"` (consomme 1 flèche, message d'erreur si 0 flèches)

Chaque méthode `attaquer()` utilise `$this->calculerDegats()` pour obtenir la valeur des dégâts.

**2.3** Créez une fonction `simulerCombat($equipe)` qui :
- Prend un tableau de personnages en paramètre
- Affiche l'attaque de chaque membre
- Calcule et affiche les dégâts totaux de l'équipe
- Utilise `instanceof` pour compter combien il y a de Guerriers, Mages et Archers
- Affiche la composition de l'équipe

**2.4** Testez avec une équipe de 5+ personnages (au moins 2 de chaque type).

### Résultat attendu (exemple)

```
=== Combat d'équipe ===
⚔️ Aragorn frappe avec son épée ! Dégâts : 80
🔮 Gandalf lance un sort ! Dégâts : 174
🏹 Legolas tire une flèche ! Dégâts : 70
⚔️ Gimli frappe avec son épée ! Dégâts : 64
🔮 Elrond lance un sort ! Dégâts : 140

Dégâts totaux de l'équipe : 528
Composition : 2 guerrier(s), 2 mage(s), 1 archer(s)
```

### Critères de réussite

- [ ] `calculerDegats()` est redéfinie dans chaque sous-classe avec sa propre formule
- [ ] `attaquer()` appelle `$this->calculerDegats()` (pas de duplication de la formule)
- [ ] La boucle `foreach` traite tous les personnages de la même façon
- [ ] `instanceof` est utilisé pour la composition de l'équipe

---

## Exercice 3 — Classe abstraite `Personnage` *(25 min)*

### Contexte

On réalise que créer un `new Personnage("Test", 100)` n'a pas de sens dans notre jeu — tout personnage doit avoir une spécialisation. On va rendre la classe abstraite.

### Consignes

**3.1** Transformez la classe `Personnage` en classe abstraite :
- Ajoutez le mot-clé `abstract` devant `class`
- Rendez `calculerDegats()` et `attaquer()` abstraites (supprimez leur implémentation par défaut)
- Ajoutez une méthode abstraite `getSpecialite()` qui retourne le nom de la spécialisation

**3.2** Modifiez `sePresenter()` dans `Personnage` pour utiliser `getSpecialite()` :

```php
public function sePresenter() {
    return "[" . $this->getSpecialite() . "] " . $this->nom 
         . " — Niveau " . $this->niveau 
         . " — PV : " . $this->pointsDeVie . "/" . $this->pointsDeVieMax;
}
```

**3.3** Implémentez `getSpecialite()` dans chaque sous-classe :
- `Guerrier` → `"Guerrier"`
- `Mage` → `"Mage"`
- `Archer` → `"Archer"`

**3.4** Supprimez la redéfinition de `sePresenter()` dans les sous-classes (celle du parent suffit maintenant grâce à `getSpecialite()`). Ajoutez plutôt une méthode `getDetails()` dans chaque sous-classe qui retourne les infos spécifiques (force, mana, précision/flèches).

**3.5** Testez que `new Personnage(...)` provoque bien une erreur, puis vérifiez que tout le reste fonctionne.

### Critères de réussite

- [ ] `Personnage` est `abstract` — `new Personnage(...)` provoque une erreur
- [ ] `calculerDegats()`, `attaquer()` et `getSpecialite()` sont `abstract` dans `Personnage`
- [ ] Les trois sous-classes implémentent les trois méthodes abstraites
- [ ] `sePresenter()` dans `Personnage` utilise `$this->getSpecialite()` (polymorphisme)

---

## Bonus — Classe `Monstre` *(si vous avez fini en avance)*

Créez une classe abstraite `Monstre` avec :
- Des propriétés `$nom`, `$pointsDeVie`, `$experienceDonnee`
- Deux sous-classes : `Gobelin` (faible, rapide, 20 XP) et `Dragon` (puissant, lent, 200 XP)
- Chacune implémente ses propres dégâts et spécialité
- Créez une fonction `affrontement($personnage, $monstre)` qui simule un combat tour par tour

---

## Rappel syntaxique

```php
// Héritage
class Fille extends Mere { }

// Appel au constructeur parent
parent::__construct($param1, $param2);

// Appel à une méthode parent
parent::methode();

// Classe abstraite
abstract class MaClasse {
    abstract public function maMethode();  // pas de corps !
    
    public function methodeConcrète() {
        // du code ici
    }
}

// Vérification de type
if ($objet instanceof MaClasse) { ... }
```
