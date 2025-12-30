<?php

class Hipotecario extends Prestamo {

    private $tipo;

     // Constructor con valor por defecto para tipo
    public function __construct() {
        $this->tipo = "hipotecario";
    }
    
    // Métodos getter y setter para tipo
    public function setTipo($tipo) {
        $this->tipo = $tipo;
    }
    
    public function getTipo() {
        return $this->tipo;
    }

}

?>