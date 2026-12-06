<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$titulo = new Titulo($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');

$titulo->delete($id);
header("Location: index.php");
?>