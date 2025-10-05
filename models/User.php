<?php
// models/User.php - Modelo de la tabla users
// Cada método maneja una operación sobre la tabla 'users'.

class User {
    private $conn; // aquí guardamos la instancia de conexión (mysqli)

    // Constructor: recibe la conexión (desde config.php) y la guarda en $this->conn
    public function __construct($db) {
        $this->conn = $db; // asignamos la conexión a la propiedad privada
    }

    // Crear usuario: recibe $name y $email y devuelve el insert_id o false
    public function create($name, $email) {
        // Preparamos la consulta con placeholders para evitar inyección SQL
        $stmt = $this->conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");

        // Vinculamos los parámetros: "ss" = dos strings
        $stmt->bind_param("ss", $name, $email);

        // Ejecutamos la consulta
        if ($stmt->execute()) {
            // Si se insertó correctamente, devolvemos el id generado por AUTO_INCREMENT
            // la propiedad insert_id está en la conexión ($this->conn)
            return $this->conn->insert_id;
        } else {
            // Si hubo error en la ejecución, devolvemos false
            return false;
        }
    }

    // Leer todos los usuarios: devuelve un array asociativo con todos los registros
    public function read() {
        // Ejecutamos una consulta simple (sin prepared) para obtener todos los usuarios
        $result = $this->conn->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC");

        // fetch_all(MYSQLI_ASSOC) devuelve un array de arrays asociativos
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Leer un usuario por id: devuelve un array asociativo o null si no existe
    public function readOne($id) {
        // Preparamos la consulta con placeholder para el id
        $stmt = $this->conn->prepare("SELECT id, name, email, created_at FROM users WHERE id = ? LIMIT 1");

        // Vinculamos el id (integer)
        $stmt->bind_param("i", $id);

        // Ejecutamos
        $stmt->execute();

        // Obtenemos el resultado; get_result requiere mysqlnd (XAMPP normalmente lo trae)
        $result = $stmt->get_result();

        // fetch_assoc devuelve el registro como array asociativo o null si no hay filas
        return $result->fetch_assoc();
    }

    // Actualizar usuario: recibe $id, $name, $email. Devuelve true/false
    public function update($id, $name, $email) {
        // Preparamos la consulta para actualizar por id
        $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");

        // Vinculamos parámetros: "ssi" = string, string, integer
        $stmt->bind_param("ssi", $name, $email, $id);

        // Ejecutamos y devolvemos el resultado booleano
        return $stmt->execute();
    }

    // Eliminar usuario: recibe $id y devuelve true/false
    public function delete($id) {
        // Preparamos la consulta de borrado
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");

        // Vinculamos el id (integer)
        $stmt->bind_param("i", $id);

        // Ejecutamos y devolvemos el resultado booleano
        return $stmt->execute();
    }
}
?>
