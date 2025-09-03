<?php
abstract class Forma {
    abstract public function area();
}

class Quadrato extends Forma {
    public function __construct(public int $lato) {}
    public function area() { return $this->lato ** 2; }
}

$q = new Quadrato(4);
echo $q->area(); // 16
