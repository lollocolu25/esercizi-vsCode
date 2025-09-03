<?php
function mioGestoreErrori($errno, $msg, $file, $line) {
    echo "Errore [$errno] $msg in $file:$line\n";
}

set_error_handler("mioGestoreErrori");

echo $variabile; // passa nel nostro gestore
