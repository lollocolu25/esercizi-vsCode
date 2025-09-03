<?php
trait Timestamp {
    public function ora() {
        return date("H:i:s");
    }
}

class Post {
    use Timestamp;
}

$p = new Post();
echo $p->ora();
