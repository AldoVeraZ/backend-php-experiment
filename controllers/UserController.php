<?php
// controllers/UserController.php
// Controlador que usa el modelo User para resolver operaciones de negocio.

// Incluimos el modelo (no la conexión aquí; la conexión la pasamos al constructor)
require_once __DIR__ . '/../models/User.php';

// Clase UserController
class UserController {
    private $model; // instancia del modelo User

    // Constructor: recibe la conexión ($db) y crea el modelo
    public function __construct($db) {
        $this->model = new User($db); // instanciamos User con la conexión
    }

    // index: devuelve todos los usuarios (para GET /users)
    public function index() {
        // llamamos al modelo y devolvemos una estructura estándar
        return [
            'ok' => true,
            'data' => $this->model->read()
        ];
    }

    // show: devuelve un solo usuario por id (para GET /users/{id})
    public function show($id) {
        // si no recibimos id válido devolvemos error
        if (!$id) {
            return ['ok' => false, 'error' => 'ID es requerido'];
        }
        $user = $this->model->readOne($id); // llamamos al modelo
        if ($user) {
            return ['ok' => true, 'data' => $user];
        } else {
            return ['ok' => false, 'error' => 'Usuario no encontrado'];
        }
    }

    // store: crea un usuario (para POST /users)
    public function store($data) {
        // validación mínima
        if (empty($data['name']) || empty($data['email'])) {
            return ['ok' => false, 'error' => 'name y email son requeridos'];
        }

        // llamar al modelo para crear
        $id = $this->model->create($data['name'], $data['email']);
        if ($id === false) {
            return ['ok' => false, 'error' => 'Error al insertar usuario'];
        }

        // devolver ok con el id insertado
        return ['ok' => true, 'inserted_id' => $id];
    }

    // update: actualiza usuario (para PUT /users/{id} o PUT con body que incluye id)
    public function update($id, $data) {
        // Validar id y campos
        if (!$id) {
            return ['ok' => false, 'error' => 'ID es requerido'];
        }
        if (empty($data['name']) || empty($data['email'])) {
            return ['ok' => false, 'error' => 'name y email son requeridos'];
        }

        // Ejecutar actualización
        $success = $this->model->update($id, $data['name'], $data['email']);
        return ['ok' => $success];
    }

    // destroy: elimina usuario por id (para DELETE /users/{id} o con id en body)
    public function destroy($id) {
        if (!$id) {
            return ['ok' => false, 'error' => 'ID es requerido'];
        }
        $success = $this->model->delete($id);
        return ['ok' => $success];
    }
}

?>

