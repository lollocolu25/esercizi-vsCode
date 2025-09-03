<?php
try {
    throw new Exception("Qualcosa è andato storto!");
} catch (Exception $e) {
    echo "Errore catturato: " . $e->getMessage();
}
