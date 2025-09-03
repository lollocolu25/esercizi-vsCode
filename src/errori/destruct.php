<?php
class Connessione {
    public function __destruct() {
        echo "Connessione chiusa!\n";
    }
}

$c = new Connessione();
