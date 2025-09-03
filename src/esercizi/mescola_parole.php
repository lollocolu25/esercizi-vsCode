<?php
$str = "Ciao come stai oggi";

// 1. Trasforma la stringa in array di parole
$words = explode(" ", $str);

// 2. Mescola l’array
shuffle($words);

// 3. Ricompone la stringa mescolata
$shuffled = implode(" ", $words);

echo "Originale: $str\n";
echo "Mescolata: $shuffled\n";
