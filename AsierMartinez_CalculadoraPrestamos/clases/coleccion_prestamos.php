<?php

class Coleccion_prestamos implements ListaPrestamos {
    public $prestamos = array();
    
    public function Comparar() {
        echo "LISTA DE PRÉSTAMOS <br><br>";
    
        foreach ($this->prestamos as $indice => $prestamo) {
            $datos = $prestamo->imprimir_prestamo();
            
            echo "PRÉSTAMO " . ($indice + 1) . "<br>";
            echo "-----------------------<br>";
            echo "Capital:       €" .$datos[0] . "<br>";
            echo "Tasa:          " . $datos[1] . "% <br>";
            echo "Plazo:         " . $datos[2] . " años <br>";
            echo "Cuota mensual: €" .$datos[3] . "<br>";
            echo "Fecha:         " . $datos[4] . "<br><br>";
        }
        echo "=========================<br>";
    }
    
    public function insertar_prestamo($prestamo) {
    if ($prestamo instanceof Prestamo) {
        $this->prestamos[] = $prestamo;
        echo "Préstamo insertado correctamente.\n";
    } else {
        echo "Error: El parámetro debe ser un objeto Prestamo.\n";
    }
}

public function eliminar_prestamo(): ?Prestamo {
    if (empty($this->prestamos)) {
        echo "No hay préstamos para eliminar.\n";
        return null;
    }
    
    $prestamoEliminado = array_shift($this->prestamos);
    echo "Préstamo eliminado correctamente.\n";
    return $prestamoEliminado;
}

public function ordenar_por_cuota(): array {
    if (empty($this->prestamos)) {
        echo "No hay préstamos para ordenar.\n";
        return [];
    }
    
    $copia_prestamos = $this->prestamos;
    
    usort($copia_prestamos, function($a, $b) {
        $cuotaA = $a->getCuota();
        $cuotaB = $b->getCuota();
        
        if ($cuotaA == $cuotaB) {
            return 0;
        }
        return ($cuotaA < $cuotaB) ? -1 : 1;
    });
    
    echo "Préstamos ordenados por cuota correctamente.\n";
    return $copia_prestamos;
}
}

?>