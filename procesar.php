<?php
// 1. SINTAXIS Y SEMÁNTICA: Activamos el tipado estricto en PHP 8.
// Esto obliga a que las funciones respeten los tipos de datos exactos.
declare(strict_types=1);

// Verificamos si los datos llegaron a través del método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. RECEPCIÓN Y CONVERSIÓN DE TIPOS (Casting)
    // Usamos el operador '??' (Null Coalescing) por si el dato no existe.
    // Todo lo que llega de $_POST es un String (texto), debemos convertirlo.
    
    $componenteRecibido = $_POST['componente'] ?? '';
    
    // Convertimos (cast) el string a número entero (int)
    $cantidad = (int) ($_POST['cantidad'] ?? 0); 
    
    // Si el checkbox está marcado existe en $_POST, de lo contrario no.
    // Lo convertimos a Booleano (true/false)
    $esInstitucional = isset($_POST['institucional']) ? true : false;

    // 3. ESTRUCTURAS DE CONTROL: Uso de 'match' (Novedad moderna de PHP)
    // Asignamos un precio base dependiendo del componente seleccionado.
    // Es más limpio y estricto que un switch clásico.
    $precioUnitario = match ($componenteRecibido) {
        'procesador'     => 350.50,
        'ram'            => 85.00,
        'almacenamiento' => 120.75,
        default          => 0.00, // Valor por defecto si hay un error
    };

    // 4. OPERADORES Y EXPRESIONES
    // Cálculo aritmético básico (Float * Int)
    $subtotal = $precioUnitario * $cantidad;
    
    // Declaración de variable para el descuento (Float)
    $descuento = 0.0;

    // Estructura de control 'if' para aplicar lógica de negocio
    if ($esInstitucional) {
        $descuento = $subtotal * 0.10; // 10% de descuento
    }

    // Expresión final
    $totalPagar = $subtotal - $descuento;

    // 5. SALIDA DE DATOS (Renderizado de respuesta)
    // Imprimimos el resultado usando HTML básico mezclado con PHP.
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>";
    echo "<title>Resultado de Cotización</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='bg-light'><div class='container mt-5'>";
    
    echo "<div class='alert alert-success shadow'>";
    echo "<h2 class='alert-heading'>Resumen de su pedido</h2>";
    echo "<hr>";
    echo "<p><strong>Componente:</strong> " . htmlspecialchars($componenteRecibido) . "</p>";
    echo "<p><strong>Cantidad:</strong> " . $cantidad . " unidades</p>";
    echo "<p><strong>Precio Unitario:</strong> $" . number_format($precioUnitario, 2) . "</p>";
    echo "<p><strong>Subtotal:</strong> $" . number_format($subtotal, 2) . "</p>";
    
    if ($esInstitucional) {
        echo "<p class='text-danger'><strong>Descuento Institucional (10%):</strong> -$" . number_format($descuento, 2) . "</p>";
    }
    
    echo "<h3><strong>Total a Pagar:</strong> $" . number_format($totalPagar, 2) . "</h3>";
    echo "<a href='index.html' class='btn btn-outline-success mt-3'>Realizar otra cotización</a>";
    echo "</div></div></body></html>";

} else {
    // Si alguien entra directamente a procesar.php sin enviar el formulario, lo redirigimos.
    header("Location: index.html");
    exit();
}
?>