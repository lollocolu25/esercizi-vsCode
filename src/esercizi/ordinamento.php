<?php
// =====================
// 1. Ordinamento array con funzioni PHP
// =====================
$numeri = [5, 2, 9, 1, 7];

// Ordine crescente
$sortCresc = $numeri;
sort($sortCresc);

// Ordine decrescente
$sortDesc = $numeri;
rsort($sortDesc);

// Ordinamento chiavi/valori associativi
$eta = [
    "Luca" => 25,
    "Marco" => 30,
    "Anna" => 22
];

$asortEta = $eta;
asort($asortEta);    // crescente valori

$arsortEta = $eta;
arsort($arsortEta);  // decrescente valori

$ksortEta = $eta;
ksort($ksortEta);    // crescente chiavi

$krsortEta = $eta;
krsort($krsortEta);  // decrescente chiavi

// =====================
// 2. Ordinamento manuale con bubble sort
// =====================
$nums = [5, 2, 9, 1, 7];
$n = count($nums);

// Bubble sort crescente
for ($i = 0; $i < $n-1; $i++) {
    for ($j = 0; $j < $n-$i-1; $j++) {
        if ($nums[$j] > $nums[$j+1]) {
            // scambio
            $temp = $nums[$j];
            $nums[$j] = $nums[$j+1];
            $nums[$j+1] = $temp;
        }
    }
}

// =====================
// 3. Stampa risultati
// =====================
echo "=== Ordinamento array con funzioni PHP ===\n";
echo "Numeri crescente: "; print_r($sortCresc);
echo "Numeri decrescente: "; print_r($sortDesc);

echo "Età ordinamento asort (valori crescente): "; print_r($asortEta);
echo "Età ordinamento arsort (valori decrescente): "; print_r($arsortEta);
echo "Età ordinamento ksort (chiavi crescente): "; print_r($ksortEta);
echo "Età ordinamento krsort (chiavi decrescente): "; print_r($krsortEta);

echo "\n=== Bubble sort crescente ===\n";
print_r($nums);
