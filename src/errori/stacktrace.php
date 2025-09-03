<?php
function livello1() { livello2(); }
function livello2() { throw new Exception("Errore nel livello 2"); }

try {
    livello1();
} catch (Exception $e) {
    echo $e->getTraceAsString();
}
