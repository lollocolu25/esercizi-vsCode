<?php
interface Logger {
    public function log(string $msg);
}

class FileLogger implements Logger {
    public function log(string $msg) {
        echo "Scrivo su file: $msg\n";
    }
}

$l = new FileLogger();
$l->log("Errore!");
