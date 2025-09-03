<?php
// Simuliamo dati inviati dall'utente
$_POST = [
    "nome" => "  Luca <script>malware</script>  ",
    "email" => "Luca@example.com",
    "eta" => "25",
    "sito" => "https://www.example.com"
];

// =====================
// 1. SANIFICAZIONE
// =====================

// Rimuove tag HTML dalla stringa
$nomeSanificato = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);

// Rimuove caratteri non validi in un’email
$emailSanificata = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

// Rimuove caratteri non numerici
$etaSanificata = filter_var($_POST['eta'], FILTER_SANITIZE_NUMBER_INT);

// Rimuove caratteri non validi in un URL
$sitoSanificato = filter_var($_POST['sito'], FILTER_SANITIZE_URL);

// =====================
// 2. VALIDAZIONE
// =====================

$valid = true;

// Controlla che la stringa non sia vuota
if (empty($nomeSanificato)) {
    echo "Nome non valido!\n";
    $valid = false;
}

// Controlla che l'email sia valida
if (!filter_var($emailSanificata, FILTER_VALIDATE_EMAIL)) {
    echo "Email non valida!\n";
    $valid = false;
}

// Controlla che l'età sia un numero positivo
if (!filter_var($etaSanificata, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]])) {
    echo "Età non valida!\n";
    $valid = false;
}

// Controlla che l'URL sia valido
if (!filter_var($sitoSanificato, FILTER_VALIDATE_URL)) {
    echo "Sito non valido!\n";
    $valid = false;
}

// =====================
// 3. Risultato finale
// =====================
if ($valid) {
    echo "Dati validi:\n";
    echo "Nome: $nomeSanificato\n";
    echo "Email: $emailSanificata\n";
    echo "Età: $etaSanificata\n";
    echo "Sito: $sitoSanificato\n";
} else {
    echo "Errore: alcuni dati non sono validi.\n";
}
