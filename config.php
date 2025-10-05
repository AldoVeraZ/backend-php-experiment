<?php
// config.php - Conexión a la base de datos (no imprime nada)

// Host, usuario, contraseña y base de datos
$host = 'localhost';           // servidor MySQL (localhost)
$db   = 'crud_demo';           // nombre de la base de datos
$user = 'crud_user';           // usuario MySQL para este proyecto
$pass = 'SecretPass666';       // contraseña del usuario

// Creamos la conexión mysqli y la guardamos en $conn
$conn = new mysqli($host, $user, $pass, $db);

// Si la conexión falla, devolvemos un error y paramos la ejecución
if ($conn->connect_error) {
    // Código HTTP 500 y un JSON con el error, luego exit para evitar ejecutar más código
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'Conexión fallida a la base de datos']);
    exit;
}

// Fijamos el conjunto de caracteres a utf8mb4 (recomendado)
$conn->set_charset('utf8mb4');

// Fin de config.php
?>
