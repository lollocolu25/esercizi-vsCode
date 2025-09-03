<?php
/**
 * Genera una password casuale sicura.
 * - Almeno 1 minuscola, 1 maiuscola, 1 cifra, 1 simbolo.
 */
function generate_secure_password(int $length = 16): string {
    if ($length < 8) {
        throw new InvalidArgumentException('Almeno 8 caratteri.');
    }

    $lower   = 'abcdefghjkmnpqrstuvwxyz';     
    $upper   = 'ABCDEFGHJKMNPQRSTUVWXYZ';     
    $digits  = '0123456789';                    
    $symbols = '!@#$%^&*()-_=+[]{};:,.?/';

    $all = $lower . $upper . $digits . $symbols;

    // Garantisci i requisiti minimi
    $password = [
        $lower[random_int(0, strlen($lower)-1)],
        $upper[random_int(0, strlen($upper)-1)],
        $digits[random_int(0, strlen($digits)-1)],
        $symbols[random_int(0, strlen($symbols)-1)],
    ];

    // Completa fino alla lunghezza richiesta
    for ($i = count($password); $i < $length; $i++) {
        $password[] = $all[random_int(0, strlen($all)-1)];
    }

    // Fisher–Yates shuffle con random_int
    for ($i = count($password) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$password[$i], $password[$j]] = [$password[$j], $password[$i]];
    }

    return implode('', $password);
}

// Esempio d'uso
$pwd = generate_secure_password(16);
echo $pwd, PHP_EOL;
