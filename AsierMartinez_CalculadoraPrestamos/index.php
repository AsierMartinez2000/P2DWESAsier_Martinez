<?php 
    
    require_once("./clases/prestamo.php");
    require_once("./clases/listaPrestamos.php");
    require_once("./clases/coleccion_prestamos.php");
    require_once("./clases/hipotecario.php");
    require_once("./clases/personal.php");
    require_once("./clases/validar.php");
    
    session_start();

    // session_destroy();

    if (!isset($_SESSION['coleccion_prestamos'])) {
        $_SESSION['coleccion_prestamos'] = new Coleccion_prestamos();
    }

    $coleccion = $_SESSION['coleccion_prestamos'];

    $mensaje = '';
    $exito = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        if (isset($_POST['accion']) && $_POST['accion'] === 'ordenar') {
            
            $prestamosOrdenados = $coleccion->ordenar_por_cuota();
            $mensaje = 'Préstamos ordenados por cuota (de menor a mayor)';
            $exito = true;
            
            echo "<h3>Préstamos ordenados por cuota:</h3>";
            foreach ($prestamosOrdenados as $indice => $prestamo) {
                $datos = $prestamo->imprimir_prestamo();
                echo "Préstamo #" . ($indice + 1) . ": ";
                echo "Cuota: " . number_format($datos[3], 2) . " €<br>";
            }
        } 
        
        elseif (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
            try {
                $prestamoEliminado = $coleccion->eliminar_prestamo();
                $datos = $prestamoEliminado->imprimir_prestamo();
                $mensaje = 'Préstamo eliminado';
                $exito = true;

                $_SESSION['coleccion_prestamos'] = $coleccion;
            } catch (Exception $e) {
                $mensaje = 'No se pudo eliminar ningún préstamo (colección vacía)';
                $exito = false;
            }
        }
        
        elseif (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
            $validador = new ValidadorPrestamo();
            $resultado = $validador->procesarFormulario($coleccion);
            
            $exito = $resultado['exito'];
            $mensaje = $resultado['mensaje'];
            
            // Guardar la colección actualizada en sesión
            $_SESSION['coleccion_prestamos'] = $coleccion;
        }

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Prestamos</title>
    <style>
        *{
            color: #FBDC00;
        }
        body {
            margin-left: 50px;
            background-color: #005724;
        }

        img {
            margin-top: -60px;
            margin-left: 360px;
            position: absolute;
            width: 100px;
            height: auto;
        }
        
        form {
            width: 300px;
            text-align: center;
        }
        
        .tipo-section {
            margin-bottom: 30px;
        }
        
        input[type="number"], 
        input[type="text"] {
            color: black;
            width: 200px;
            margin-bottom: 10px;
        }
        
        button {
            color:black;
            margin-top: 15px;
        }
        
    </style>
</head>
<body>
    <h1>Calculadora Prestamos</h1> 
    <img src="../CajaRuralCuenca.png" alt="CajaRuralCuenca">
    <h2>Asier Martinez</h2>
    
    <?php if ($mensaje): ?>
        <div class="message">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>
    
    <?php 
    require_once("./clases/formulario.php"); 

    if (isset($coleccion) && !empty($coleccion->prestamos)) {
        echo "<h3>Préstamos en la colección:</h3>";
        $coleccion->Comparar();
    } else {
        echo "<p>No hay préstamos.</p>";
    }
    ?>    

</body>
</html>