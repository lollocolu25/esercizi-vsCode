<?php
$str = "Ciao come stai oggi";

// Trasforma la stringa in array di parole
$words = explode(" ", $str);

// Mescola l’array
shuffle($words);

//Ricompone la stringa mescolata
$shuffled = implode(" ", $words);

echo "Originale: $str\n";
echo "Mescolata: $shuffled";
