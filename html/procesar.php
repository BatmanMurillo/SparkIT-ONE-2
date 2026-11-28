<?php
// Incluir el archivo de conexión (esto inicializa la variable $pdo)
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    /
    $nombre = trim($_POST["nombre"] ?? '');
    $correo = filter_var(trim($_POST["correo"] ?? ''), FILTER_SANITIZE_EMAIL);
    $empresa = trim($_POST["empresa"] ?? '');
    $servicio = trim($_POST["servicio"] ?? '');
    $presupuesto = trim($_POST["presupuesto"] ?? '');
    $plazo = trim($_POST["plazo"] ?? '');
    $detalles = trim($_POST["detalles"] ?? '');

    
    if (empty($nombre) || empty($correo) || empty($servicio)) {
        http_response_code(400);
        echo "Por favor completa los campos obligatorios.";
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "El correo electrónico no es válido.";
        exit;
    }

    try {
        // 3. Inserción segura usando la conexión $pdo ya disponible
        $sql = "INSERT INTO solicitudes (nombre, correo, empresa, servicio, presupuesto, plazo, detalles) 
                VALUES (:nombre, :correo, :empresa, :servicio, :presupuesto, :plazo, :detalles)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'empresa' => $empresa,
            'servicio' => $servicio,
            'presupuesto' => $presupuesto,
            'plazo' => $plazo,
            'detalles' => $detalles
        ]);

        http_response_code(200);
        echo "¡Gracias, $nombre! Tu solicitud ha sido guardada con éxito.";

    } catch (\PDOException $e) {
        http_response_code(500);
        echo "Error al guardar los datos en la base de datos.";
    }

} else {
    http_response_code(403);
    echo "Acceso no autorizado.";
}
?>