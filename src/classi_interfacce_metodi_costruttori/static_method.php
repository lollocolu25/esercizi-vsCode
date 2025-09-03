<?php
class Contatore {
    public static int $valore = 0;

    public static function incrementa() {
        self::$valore++;
    }
}

Contatore::incrementa();
Contatore::incrementa();
echo Contatore::$valore; // 2
