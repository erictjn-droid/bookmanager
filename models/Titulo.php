<?php
class Titulo {
    private $conn;
    private $table_name = "titulos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        // hago un join pa traer el nombre de la editorial
        $query = "SELECT t.*, p.nombre_pub FROM " . $this->table_name . " t LEFT JOIN publicadores p ON t.id_pub = p.id_pub";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getPublicadores() {
        $query = "SELECT id_pub, nombre_pub FROM publicadores";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($titulo, $precio, $id_pub) {
        $query = "INSERT INTO " . $this->table_name . " (titulo, precio, id_pub) VALUES (:titulo, :precio, :id_pub)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":id_pub", $id_pub);

        if($stmt->execute()) { return true; }
        return false;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_titulo = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $titulo, $precio, $id_pub) {
        $query = "UPDATE " . $this->table_name . " SET titulo = :titulo, precio = :precio, id_pub = :id_pub WHERE id_titulo = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":id_pub", $id_pub);
        $stmt->bindParam(":id", $id);

        if($stmt->execute()) { return true; }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_titulo = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        if($stmt->execute()) { return true; }
        return false;
    }
}
?>