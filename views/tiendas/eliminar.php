<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tienda = new Tienda($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');

// intente validar si existia antes de borrar
// "error no funciona" me daba error si el id no existia
$tienda->delete($id);
header("Location: index.php");
?>