<?php
$utenti = [
    ["id" => 1, "nome" => "Luca", "eta" => 25],
    ["id" => 2, "nome" => "Marco", "eta" => 30],
    ["id" => 3, "nome" => "Anna", "eta" => 22],
    ["id" => 4, "nome" => "Giulia", "eta" => 28]
];

// Estraggo tutti i nomi usando array_column
$nomi = array_column($utenti, "nome");

print_r($nomi);
