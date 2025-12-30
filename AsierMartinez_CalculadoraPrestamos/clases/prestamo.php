<?php

abstract class Prestamo {
    protected $capital_inicial;
    protected $tasa_anual;
    protected $años_amortizacion;
    protected $fecha;
    protected $cuota;

    // Metodos getter y setters
    public function setcapital_inicial ($capital_inicial){
        $this->capital_inicial = $capital_inicial;
    }

    public function getcapital_inicial(){
        return $this->capital_inicial;
    }
    
    public function settasa_anual ($tasa_anual){
        $this->tasa_anual = $tasa_anual;
    }

    public function gettasa_anual(){
        return $this->tasa_anual;
    }

    public function setaños_amortizacion ($años_amortizacion){
        $this->años_amortizacion = $años_amortizacion;
    }

    public function getaños_amortizacion(){
        return $this->años_amortizacion;
    }

    public function setFecha ($fecha){
        $this->fecha = $fecha;
    }

    public function getFecha(){
        return $this->fecha;
    }

    public function setCuota ($cuota){
        $this->cuota = $cuota;
    }

    public function getCuota(){
        return $this->cuota;
    }

    public function calculo_Cuota(){
        $capital = $this->capital_inicial;
        $interes = ($this->tasa_anual/100)/12; //Entre 100 primero porque nos llega un %, y hay que pasarlo a decimales.
        $amortizacion = ($this->años_amortizacion)*12;

        $numerador = ($interes * pow((1+$interes),$amortizacion));
        $denominador = (pow((1+$interes),$amortizacion)-1);
        $cuota = $capital * ($numerador/$denominador);

        $this->cuota = $cuota;
    }


    public function imprimir_prestamo(){

        $arrayImprimir = [$this->capital_inicial, $this->tasa_anual, $this->años_amortizacion, $this->cuota, $this->fecha];
        return $arrayImprimir;

    }


}

?>