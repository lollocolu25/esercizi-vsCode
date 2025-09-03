<?php
function mioGestore($e) {
    echo "Eccezione non gestita: " . $e->getMessage();
}

set_exception_handler("mioGestore");

throw new Exception("Boom!"); // Non c'è try/catch ma viene gestito
