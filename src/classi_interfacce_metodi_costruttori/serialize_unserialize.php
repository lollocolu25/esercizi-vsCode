<?php
class Utente {
    public function __construct(public string $nome) {}
}

$u = new Utente("Marco");
$str = serialize($u);
echo $str . "\n";

$u2 = unserialize($str);
echo $u2->nome;
