<?php
try {
    echo "Provo...\n";
    throw new Exception("Errore!");
} catch (Exception $e) {
    echo "Catturato\n";
} finally {
    echo "Chiudo risorse\n";
}
