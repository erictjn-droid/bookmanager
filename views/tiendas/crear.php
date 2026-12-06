<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tienda = new Tienda($db);

if ($_POST) {
    $tienda->create($_POST['nombre'], $_POST['direccion'], $_POST['ciudad']);
    header("Location: index.php");
}

include '../../includes/header.php';
?>

<h2>Crear Tienda</h2>
<form action="" method="POST" class="mt-4">
    <div class="mb-3">
        <label>Nombre de la Tienda:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Dirección:</label>
        <input type="text" name="direccion" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Ciudad:</label>
        <input type="text" name="ciudad" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../../includes/footer.php'; ?>