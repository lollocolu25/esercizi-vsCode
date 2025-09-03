<?php
class Base {
    public static function saluta() {
        echo "Ciao dal genitore!\n";
    }
}

class Figlio extends Base {}

Figlio::saluta(); // "Ciao dal genitore!"
