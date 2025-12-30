<form action="index.php" method="post">
    <div class="tipo-section">
        <label for="tipo">Personal -></label>
        <input type="radio" name="tipo" id="tipo" value="personal">
        <label for="tipo2">Hipotecario -></label>
        <input type="radio" name="tipo" id="tipo2" value="hipotecario">
    </div>
    
    <div>
        <label for="capital">Capital Inicial: </label><br>
        <input type="number" id="capital" name="capital">
    </div>
    
    <div>
        <label for="interes">Tasa de Interes: </label><br>
        <input type="text" id="interes" name="interes">
    </div>
    
    <div>
        <label for="plazo">Plazo de amortización (en años): </label><br>
        <input type="text" id="plazo" name="plazo">
    </div>
    
    <button type="submit" name="accion" value="agregar">Agregar Préstamo</button>
    
    <button type="submit" name="accion" value="ordenar">Ordenar por Cuota</button>
    
    <button type="submit" name="accion" value="eliminar">Eliminar Primer Préstamo</button>
</form>