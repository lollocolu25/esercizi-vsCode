<?php
class DatabaseException extends Exception {}

try {
    throw new DatabaseException("Connessione fallita");
} catch (DatabaseException $e) {
    echo "Errore DB: " . $e->getMessage();
}
