<?php
$str1 = "CiaoMondo";
$str2 = "Ciao-Mondo";
$str3 = "1234567890";
$str4 = "CiaoMondo";

// 1. Inserire spazio in posizione precisa (dopo "Ciao")
$mod1 = substr($str1, 0, 4) . " " . substr($str1, 4);

// 2. Sostituire un carattere con se stesso + spazio
$mod2 = str_replace("-", " - ", $str2);

// 3. Inserire spazio ogni N caratteri (ogni 2 numeri)
$mod3 = chunk_split($str3, 2, " ");

// 4. Inserire spazio prima delle lettere maiuscole
$mod4 = preg_replace('/([A-Z])/', ' $1', $str4);
$mod4 = trim($mod4); // rimuove eventuale spazio iniziale

// Stampa i risultati
echo "Originale 1: $str1 → Modificata: $mod1\n";
echo "Originale 2: $str2 → Modificata: $mod2\n";
echo "Originale 3: $str3 → Modificata: $mod3\n";
echo "Originale 4: $str4 → Modificata: $mod4\n";
