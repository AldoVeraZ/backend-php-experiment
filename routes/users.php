<?php
// routes/users.php
// Enrutador para /users y /users/{id}
// Este archivo:
//  - configura CORS y headers
//  - incluye config.php para obtener $conn
//  - incluye y crea UserController
//  - analiza la ruta y el método HTTP
//  - ejecuta el método correspondiente y devuelve JSON

// 1) CORS y preflight (útil durante desarrollo con React en otro puerto)
header("Access-Control-Allow-Origin: *"); // en producción restringir el origen
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit; // para preflight devolvemos sin contenido
}

// 2) Respuesta en JSON
header('Content-Type: application/json; charset=utf-8');

// 3) Incluimos la configuración (esto crea $conn) y el controlador
require_once __DIR__ . '/../config.php';               // obtiene $conn
require_once __DIR__ . '/../controllers/UserController.php'; // carga la clase controlador

// 4) Creamos instancia del controlador pasando la conexión
$controller = new UserController($conn);

// 5) Determinar la "ruta" que pidió el cliente
// Preferimos estas fuentes (en orden): PATH_INFO, query param 'route', derivar de REQUEST_URI
$pathInfo = '';
if (!empty($_SERVER['PATH_INFO'])) {
    // Ej: si llamaste routes/users.php/users/1 entonces PATH_INFO = /users/1
    $pathInfo = $_SERVER['PATH_INFO'];
} elseif (!empty($_GET['route'])) {
    // Si usás ?route=users/1
    $pathInfo = '/' . trim($_GET['route'], '/');
} else {
    // Derivamos desde REQUEST_URI y SCRIPT_NAME
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // ruta solicitada
    $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])); // ruta del script
    if ($scriptName !== '/') {
        // quitamos la parte del script para obtener la ruta restante
        $pathInfo = substr($requestUri, strlen($scriptName));
    } else {
        $pathInfo = $requestUri;
    }
}

// Normalizamos la ruta
$pathInfo = '/' . trim($pathInfo, '/'); // ejemplo: '/users' o '/users/1'
$segments = array_values(array_filter(explode('/', trim($pathInfo, '/')))); // ['users','1'] o ['users']

// 6) Método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// 7) Lógica de ruteo simple:
// Queremos soportar:
//  - GET /users            -> listar
//  - GET /users/{id}       -> obtener 1
//  - POST /users           -> crear (body JSON: {name,email})
//  - PUT /users/{id}       -> actualizar (body JSON: {name,email})
//  - DELETE /users/{id}    -> eliminar
// Además permitimos enviar id en el body si no está en la URL.

$response = null; // aquí guardamos la respuesta del controlador
$status = 200;    // código HTTP por defecto

// Si no hay segmento 0 o no es 'users' devolvemos 404
if (!isset($segments[0]) || $segments[0] !== 'users') {
    $status = 404;
    $response = ['ok' => false, 'error' => 'Ruta no encontrada'];
    http_response_code($status);
    echo json_encode($response);
    exit;
}

// Extraer id si existe en la URL (segments[1])
$id = null;
if (isset($segments[1]) && is_numeric($segments[1])) {
    $id = (int) $segments[1];
}

// Leer body JSON (si lo hay) y convertir a array asociativo
$rawBody = file_get_contents("php://input");
$body = [];
if (!empty($rawBody)) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $body = $decoded;
    }
}

// Ruteo según método
switch ($method) {
    case 'GET':
        if ($id !== null) {
            // GET /users/{id}
            $response = $controller->show($id);
            $status = ($response['ok'] ? 200 : 404);
        } else {
            // GET /users
            $response = $controller->index();
            $status = 200;
        }
        break;

    case 'POST':
        // POST /users  (usar body JSON)
        $response = $controller->store($body);
        $status = ($response['ok'] ? 201 : 400); // 201 Created si OK
        break;

    case 'PUT':
        // PUT /users/{id} preferible; sino id puede venir en body
        if ($id === null && isset($body['id'])) $id = (int)$body['id'];
        $response = $controller->update($id, $body);
        $status = ($response['ok'] ? 200 : 400);
        break;

    case 'DELETE':
        // DELETE /users/{id} preferible; sino id en body
        if ($id === null && isset($body['id'])) $id = (int)$body['id'];
        $response = $controller->destroy($id);
        $status = ($response['ok'] ? 200 : 400);
        break;

    default:
        $response = ['ok' => false, 'error' => 'Método no soportado'];
        $status = 405;
        break;
}

// 8) Enviamos la respuesta con el código HTTP correspondiente
http_response_code($status);
echo json_encode($response);
exit;
