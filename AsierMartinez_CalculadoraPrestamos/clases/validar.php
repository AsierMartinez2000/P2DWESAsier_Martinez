<?php

class ValidadorPrestamo {
    
    public function validarFormulario() {
        // Validar que todos los campos estén presentes en $_POST
        if (!isset($_POST['tipo']) || !isset($_POST['capital']) || 
            !isset($_POST['interes']) || !isset($_POST['plazo'])) {
            return [
                'exito' => false,
                'mensaje' => 'Todos los campos son obligatorios',
                'prestamo' => null
            ];
        }
        
        $tipo = $_POST['tipo'];
        $capital = $_POST['capital'];
        $tasa = $_POST['interes'];
        $plazo = $_POST['plazo'];
        $fecha = date('d-m-Y'); // Fecha actual
        
        // Validar tipo, hay que hacerlo por si intentan hacer el lio cambiando el html desde el navegador.
        if ($tipo !== 'personal' && $tipo !== 'hipotecario') {
            return [
                'exito' => false,
                'mensaje' => 'Tipo de préstamo no válido',
                'prestamo' => null
            ];
        }
        
        // VALIDACIONES ESPECÍFICAS SEGÚN TIPO, lo hacemos antes de crear el objeto, no vi claro el crear un objeto que no vamos a usar.
        
        if ($tipo === 'personal') {
            if ($capital < 0 || $capital > 60000) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos personales, el capital debe estar entre 0 y 60.000€',
                    'prestamo' => null
                ];
            }
            
            if ($tasa < 5 || $tasa > 15) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos personales, la tasa debe estar entre 5% y 15%',
                    'prestamo' => null
                ];
            }
            
            if ($plazo < 0 || $plazo > 10) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos personales, el plazo debe ser entre 0 y 10 años',
                    'prestamo' => null
                ];
            }
            
        } elseif ($tipo === 'hipotecario') {
            if ($capital < 0 || $capital > 250000) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos hipotecarios, el capital debe estar entre 0 y 250.000€',
                    'prestamo' => null
                ];
            }
            
            if ($tasa < 0.5 || $tasa > 8) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos hipotecarios, la tasa debe estar entre 0.5% y 8%',
                    'prestamo' => null
                ];
            }
            
            if ($plazo < 0 || $plazo > 30) {
                return [
                    'exito' => false,
                    'mensaje' => 'Para préstamos hipotecarios, el plazo debe ser entre 10 y 30 años',
                    'prestamo' => null
                ];
            }
        }
        
        //Creamos el objeto si hemos llegado aqui.

            if ($tipo === 'personal') {
                $prestamo = new Personal();
            } else {
                $prestamo = new Hipotecario();
            }

            $prestamo->setcapital_inicial($capital);
            $prestamo->settasa_anual($tasa);
            $prestamo->setaños_amortizacion($plazo);
            $prestamo->setFecha($fecha);
            $prestamo->calculo_Cuota();
            
            return [
                'exito' => true,
                'mensaje' => 'Préstamo creado correctamente',
                'prestamo' => $prestamo
            ];
            
    }
    
    public function procesarFormulario(Coleccion_prestamos $coleccion) {
        $resultado = $this->validarFormulario();
        
        if ($resultado['exito'] && $resultado['prestamo'] !== null) {

                $coleccion->insertar_prestamo($resultado['prestamo']);
                $resultado['mensaje'] = 'Préstamo validado y agregado correctamente';
            
        }
        
        return $resultado;
    }
}

?>