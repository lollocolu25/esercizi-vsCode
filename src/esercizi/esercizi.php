<?php
class Test
{
    public function buildRandomListPositives(int $size, int $maxNum): array {
        $retRandomList = [];
        while ($size > 0) {
            $retRandomList[] = random_int(0, $maxNum - 1);
            $size--;
        }
        return $retRandomList;
    }

    public function stampa(array $numbers): void {
        echo "[ " . implode(" ", $numbers) . " ]\n";
    }
}

// ----------------------
// Programma principale
// ----------------------
$test = new Test();

while (true) {
    echo "\n====================\n";
    echo "   MENU ESERCIZI\n";
    echo "====================\n";
    echo "1) Somma di una lista casuale (con procedimento)\n";
    echo "2) Massimo di una lista casuale (con procedimento)\n";
    echo "3) Minimo di una lista casuale (con procedimento)\n";
    echo "4) Media di una lista casuale (con procedimento)\n";
    echo "6) Conta numeri dispari (con procedimento)\n";
    echo "7) Stampa un elemento data la posizione\n";
    echo "8) Ordina lista crescente (con procedimento)\n";
    echo "9) Ordina lista decrescente (con procedimento)\n";
    echo "10) numeri pari)\n";
    echo "0) Esci\n";
    echo "Scelta: ";

    $scelta = trim(fgets(STDIN));

    if ($scelta === "0") {
        echo "Uscita...\n";
        exit(0);
    }

    echo "Lunghezza lista: ";
    $len = (int)trim(fgets(STDIN));
    echo "Valore massimo (escluso): ";
    $max = (int)trim(fgets(STDIN));

    $lista = $test->buildRandomListPositives($len, $max);
    echo "Lista generata: ";
    $test->stampa($lista);

    switch ($scelta) {
        case "1": // SOMMA
            echo "\n--- Procedimento Somma ---\n";
            $somma = 0;
            foreach ($lista as $n) {
                echo "Aggiungo $n alla somma (parziale = $somma)\n";
                $somma += $n;
            }
            echo "Risultato finale: Somma = $somma\n";
            break;

        case "2": // MASSIMO
            echo "\n--- Procedimento Massimo ---\n";
            $maxVal = $lista[0];
            echo "Parto dal primo valore: $maxVal\n";
            foreach ($lista as $n) {
                if ($n > $maxVal) {
                    echo "$n è maggiore di $maxVal → aggiorno massimo\n";
                    $maxVal = $n;
                } else {
                    echo "$n NON è maggiore di $maxVal → massimo invariato\n";
                }
            }
            echo "Risultato finale: Massimo = $maxVal\n";
            break;

        case "3": // MINIMO
            echo "\n--- Procedimento Minimo ---\n";
            $minVal = $lista[0];
            echo "Parto dal primo valore: $minVal\n";
            foreach ($lista as $n) {
                if ($n < $minVal) {
                    echo "$n è minore di $minVal → aggiorno minimo\n";
                    $minVal = $n;
                } else {
                    echo "$n NON è minore di $minVal → minimo invariato\n";
                }
            }
            echo "Risultato finale: Minimo = $minVal\n";
            break;

        case "4": // MEDIA
            echo "\n--- Procedimento Media ---\n";
            $somma = 0;
            foreach ($lista as $n) {
                echo "Aggiungo $n alla somma (parziale = $somma)\n";
                $somma += $n;
            }
            $media = $somma / count($lista);
            echo "Somma totale = $somma\n";
            echo "Numero elementi = " . count($lista) . "\n";
            echo "Risultato finale: Media = $media\n";
            break;


        case "6": // NUMERI DISPARI
            echo "\n--- Procedimento Conto Dispari ---\n";
            $count = 0;
            foreach ($lista as $n) {
                if ($n % 2 != 0) {
                    $count++;
                    echo "$n è dispari → incremento conteggio (ora = $count)\n";
                } else {
                    echo "$n è pari → conteggio invariato\n";
                }
            }
            echo "Risultato finale: Numeri dispari = $count\n";
            break;

        case "7": // ELEMENTO A POSIZIONE
            echo "\n--- Procedimento Stampa Elemento ---\n";
            echo "Inserisci posizione (1-" . count($lista) . "): ";
            $pos = (int)trim(fgets(STDIN)) - 1;
            if ($pos >= 0 && $pos < count($lista)) {
                echo "Scelto indice $pos → elemento = " . $lista[$pos] . "\n";
            } else {
                echo "Posizione non valida!\n";
            }
            break;

        case "8": // ORDINAMENTO CRESCENTE
            echo "\n--- Procedimento Ordinamento Crescente ---\n";
            $ordinata = $lista;
            sort($ordinata);
            echo "Lista ordinata passo finale: ";
            $test->stampa($ordinata);
            break;

        case "9": // ORDINAMENTO DECRESCENTE
            echo "\n--- Procedimento Ordinamento Decrescente ---\n";
            $ordinata = $lista;
            rsort($ordinata);
            echo "Lista ordinata passo finale: ";
            $test->stampa($ordinata);
            break;

        case "10": // NUMERI PARI
            echo "\n--- Stampanumeri pari di una lista ---\n";
            $separatore = " - ";
            $output = "";
            foreach ($lista as $n) {
                if ($n % 2 == 0) {
                    $output .= $n.$separatore;
                }
            }

            $output = trim($output,$separatore);
            echo $output;
        break;

        default:
            echo "Scelta non valida!\n";
    }
}
