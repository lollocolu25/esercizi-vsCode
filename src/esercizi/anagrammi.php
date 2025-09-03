<?php
function isAnagram(string $word1, string $word2): bool {
    // Rimuove spazi e minuscola per confronto uniforme
    $w1 = strtolower(str_replace(' ', '', $word1));
    $w2 = strtolower(str_replace(' ', '', $word2));

    // Controlla la lunghezza
    if (strlen($w1) !== strlen($w2)) {
        return false;
    }

    // Trasforma in array di lettere
    $arr1 = str_split($w1);
    $arr2 = str_split($w2);

    // Ordina gli array
    sort($arr1);
    sort($arr2);

    // Confronta array ordinati
    return $arr1 === $arr2;
}

// Esempi di utilizzo
$w1 = "Roma";
$w2 = "Amor";

if (isAnagram($w1, $w2)) {
    echo "$w1 e $w2 sono anagrammi\n";
} else {
    echo "$w1 e $w2 non sono anagrammi\n";
}

$w3 = "Ciao";
$w4 = "Oica";

if (isAnagram($w3, $w4)) {
    echo "$w3 e $w4 sono anagrammi\n";
} else {
    echo "$w3 e $w4 non sono anagrammi\n";
}
