<?php
$base_url = "http://localhost/bookmanager"; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background-color: #212529; color: white; padding-top: 20px;}
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background-color: #343a40; }
        .content { padding: 20px; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar col-md-2">
        <h4 class="text-center">BookManager</h4>
        <hr>
        <a href="<?php echo $base_url; ?>/index.php">Inicio</a>
        <a href="<?php echo $base_url; ?>/views/tiendas/index.php">Tiendas</a>
        <a href="<?php echo $base_url; ?>/views/titulos/index.php">Títulos</a>
    </div>
    <div class="col-md-10 content">