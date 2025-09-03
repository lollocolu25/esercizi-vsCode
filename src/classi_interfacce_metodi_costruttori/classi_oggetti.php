<?php
echo "=== Esercizi Classi e Oggetti PHP ===\n\n";

// ==============================
// Esercizio 1 – Classi e oggetti
// ==============================
class Automobile {
    public $marca;
    public $modello;
    public $anno;

    public function stampaDettagli() {
        echo "Marca: $this->marca, Modello: $this->modello, Anno: $this->anno\n";
    }
}

$auto1 = new Automobile();
$auto1->marca = "Fiat";
$auto1->modello = "500";
$auto1->anno = 2020;
$auto1->stampaDettagli();

$auto2 = new Automobile();
$auto2->marca = "Tesla";
$auto2->modello = "Model 3";
$auto2->anno = 2022;
$auto2->stampaDettagli();

echo "\n";

// ==============================
// Esercizio 2 e 3 – Rettangolo con costruttore
// ==============================
class Rettangolo {
    private float $larghezza;
    private float $altezza;

    public function __construct(float $larghezza, float $altezza) {
        $this->larghezza = $larghezza;
        $this->altezza = $altezza;
    }

    public function calcolaArea(): float {
        return $this->larghezza * $this->altezza;
    }

    public function calcolaPerimetro(): float {
        return 2 * ($this->larghezza + $this->altezza);
    }

    // Getter e Setter
    public function getLarghezza(): float { return $this->larghezza; }
    public function getAltezza(): float { return $this->altezza; }

    public function setLarghezza(float $l) { if($l>0) $this->larghezza=$l; }
    public function setAltezza(float $h) { if($h>0) $this->altezza=$h; }
}

$rett1 = new Rettangolo(5, 10);
$rett2 = new Rettangolo(3, 7);

echo "Rettangolo1: Area=".$rett1->calcolaArea().", Perimetro=".$rett1->calcolaPerimetro()."\n";
echo "Rettangolo2: Area=".$rett2->calcolaArea().", Perimetro=".$rett2->calcolaPerimetro()."\n\n";

// ==============================
// Esercizio 4 – Constructor Property Promotion
// ==============================
class RettangoloCompatto {
    public function __construct(
        public float $larghezza,
        public float $altezza
    ) {}

    public function calcolaArea(): float { return $this->larghezza * $this->altezza; }
    public function calcolaPerimetro(): float { return 2*($this->larghezza+$this->altezza); }
}

$rett3 = new RettangoloCompatto(altezza:8, larghezza:4);
echo "RettangoloCompatto: Area=".$rett3->calcolaArea().", Perimetro=".$rett3->calcolaPerimetro()."\n\n";

// ==============================
// Esercizio 6 e 7 – Ereditarietà e parent::__construct
// ==============================
class Persona {
    public string $nome;
    public string $cognome;

    public function __construct(string $nome, string $cognome) {
        $this->nome = $nome;
        $this->cognome = $cognome;
    }

    public function presenta() {
        echo "Ciao, sono $this->nome $this->cognome\n";
    }
}

class Studente extends Persona {
    public string $matricola;

    public function __construct(string $nome, string $cognome, string $matricola) {
        parent::__construct($nome, $cognome);
        $this->matricola = $matricola;
    }

    public function presenta() {
        echo "Ciao, sono $this->nome $this->cognome, matricola $this->matricola\n";
    }
}

$studente1 = new Studente("Luca", "Rossi", "12345");
$studente1->presenta();

echo "\n";

// ==============================
// Esercizio 10 – Proprietà readonly
// ==============================
class Punto {
    public readonly float $x;
    public readonly float $y;

    public function __construct(float $x, float $y) {
        $this->x = $x;
        $this->y = $y;
    }
}

$punto = new Punto(5, 10);
echo "Punto: x={$punto->x}, y={$punto->y}\n";

// Tentativo di modifica (commentato perché darebbe errore)
// $punto->x = 20;

