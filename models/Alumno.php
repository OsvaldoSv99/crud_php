<?php
require_once __DIR__ . '/../config/database.php';

class Alumno {
    private $conexion;
    private $table = 'alumnos';

    public function __construct() {
        $db = new Database();
        $this->conexion = $db->getConexion();
    }

    public function getAll() {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $result = mysqli_query($this->conexion, $sql);
        
        if ($result) {
            return mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
        return [];
    }

    public function getById($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($nombre, $nocontrol) {
        // Validar datos
        $nombre = $nombre;
        $nocontrol = $nocontrol;

        if (empty($nombre) || empty($nocontrol)) {
            return ['success' => false, 'message' => 'Todos los campos son requeridos'];
        }

        $stmt = $this->conexion->prepare("INSERT INTO " . $this->table . " (nombre, nocontrol) VALUES (?, ?)");
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error en la preparación: ' . $this->conexion->error];
        }

        $stmt->bind_param("ss", $nombre, $nocontrol);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Alumno creado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al crear: ' . $stmt->error];
        }
    }

    public function update($id, $nombre, $nocontrol) {
        // Validar datos
        $nombre = $nombre;
        $nocontrol = $nocontrol;

        if (empty($nombre) || empty($nocontrol)) {
            return ['success' => false, 'message' => 'Todos los campos son requeridos'];
        }

        $stmt = $this->conexion->prepare("UPDATE " . $this->table . " SET nombre = ?, nocontrol = ? WHERE id = ?");
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error en la preparación: ' . $this->conexion->error];
        }

        $stmt->bind_param("ssi", $nombre, $nocontrol, $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Alumno actualizado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al actualizar: ' . $stmt->error];
        }
    }

    public function delete($id) {
        $stmt = $this->conexion->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error en la preparación: ' . $this->conexion->error];
        }

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Alumno eliminado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al eliminar: ' . $stmt->error];
        }
    }
}
?>
