<?php
class Database {
    private $host = "localhost";
    private $db_name = "crud_php";
    private $db_user = "root";
    private $db_pass = "";
    private $conexion;

    public function connect() {
        $this->conexion = mysqli_connect(
            $this->host,
            $this->db_user,
            $this->db_pass,
            $this->db_name
        );

        if (mysqli_connect_error()) {
            die("Error de conexión: " . mysqli_connect_error());
        }

        // Configurar charset
        mysqli_set_charset($this->conexion, "utf8");
        return $this->conexion;
    }

    public function getConexion() {
        if (!$this->conexion) {
            $this->connect();
        }
        return $this->conexion;
    }
}
?>
