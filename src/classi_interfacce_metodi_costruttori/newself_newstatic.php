<?php
class Base {
    public static function creaSelf() { return new self(); }
    public static function creaStatic() { return new static(); }
}

class Figlio extends Base {}

var_dump(Base::creaSelf());   // Base
var_dump(Figlio::creaSelf()); // Base
var_dump(Figlio::creaStatic());// Figlio
