<?php
class Tienda {
    private $conn;
    private $table_name = "tiendas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($nombre, $direccion, $ciudad) {
        $query = "INSERT INTO " . $this->table_name . " (nombre_tienda, direcc_tienda, ciudad) VALUES (:nombre, :direccion, :ciudad)";
        $stmt = $this->conn->prepare($query);
        
        $nombre = htmlspecialchars(strip_tags($nombre));
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":ciudad", $ciudad);

        if($stmt->execute()) { return true; }
        return false;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_tienda = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nombre, $direccion, $ciudad) {
        $query = "UPDATE " . $this->table_name . " SET nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad WHERE id_tienda = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":ciudad", $ciudad);
        $stmt->bindParam(":id", $id);

        if($stmt->execute()) { return true; }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_tienda = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        if($stmt->execute()) { return true; }
        return false;
    }
}
?>