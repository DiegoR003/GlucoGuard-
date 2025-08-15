<?php
class Conexion {
    private $servidor = "localhost";
    private $usuario = "root";
    private $contraseña = "";
    private $base_de_datos = "glucomed";
    public $conexion;

    public function __construct() {
        $this->conexion = new mysqli($this->servidor, $this->usuario, $this->contraseña, $this->base_de_datos);

        //  conexión  exitosa
        if ($this->conexion->connect_error) {
            die("Conexión fallida: " . $this->conexion->connect_error);
        }
    }

    public function getConexion() {
        return $this->conexion;
    }

    public function query($sql) {
        return $this->conexion->query($sql);
    }

    public function insert($table, $data){
        $result = $this->conexion->query("INSERT INTO $table VALUES (null, $data)") or die($this->conexion->error);

        if ($result) {
            return true;
        }

        return false;
    }

    public function search($table, $condition){
        $result = $this->conexion->query("SELECT * FROM $table WHERE $condition") or die($this->conexion->error);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        return false;
    }

    public function search_all($table){
        $result = $this->conexion->query("SELECT * FROM $table") or die($this->conexion->error);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return false;
    }

    public function update($table, $campos, $condition){
        $result = $this->conexion->query("UPDATE $table SET $campos WHERE $condition") or die($this->conexion->error);

        if ($result) {
            return true;
        }

        return false;
    }

    public function delete($table, $condition){
        $result = $this->conexion->query("DELETE FROM $table WHERE $condition") or die($this->conexion->error);

        if ($result) {
            return true;
        }

        return false;
    }

    public function select($table, $columns = "*", $condition = ""){
        $query = "SELECT $columns FROM $table";

        if (!empty($condition)) {
            $query .= " WHERE $condition";
        }

        $result = $this->conexion->query($query);

        if (!$result) {
            die("Error en la consulta: " . $this->conexion->error);
        }

        return $result;
    }
}
?>
