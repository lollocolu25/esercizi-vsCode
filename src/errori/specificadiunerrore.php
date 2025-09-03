<?php
try {
    throw new Exception("Errore grave", 500);
} catch (Exception $e) {
    echo "Messaggio: " . $e->getMessage() . "\n";
    echo "Codice: " . $e->getCode() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Linea: " . $e->getLine() . "\n";
}
