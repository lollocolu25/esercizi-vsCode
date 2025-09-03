<?php
class Utente {
    public function __construct(public string $nome) {}
}

class GestoreUtenti {
    public function stampa(Utente $utente) {
        echo "Nome utente: " . $utente->nome . "\n";
    }
}

$g = new GestoreUtenti();
$g->stampa(new Utente("Luca")); // OK
// $g->stampa("Marco"); // ERRORE!
