<?php
// Redirect in base alla lingua

$lingueSito = ['it', 'en'];
$preferenze = $_SERVER['HTTP_ACCEPT_LANGUAGE'];

$lingueDiPrefereza = explode(',',$preferenze);

foreach($lingueDiPrefereza as $preferenza) {
    $preferenza = substr($preferenza, 0, 2);
    if(in_array($preferenza, $lingueSito)) {
        header("location: /corsi/php/$preferenza");
        exit;
    }
}