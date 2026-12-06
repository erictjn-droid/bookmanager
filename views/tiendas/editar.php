<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tienda = new Tienda($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');
$datos = $tienda->getById($id);

if ($_POST) {
    $tienda->update($id, $_POST['nombre'], $_POST['direccion'], $_POST['ciudad']);
    header("Location: index.php");
}

include '../../includes/header.php';
?>

<h2>Editar Tienda</h2>
<form action="" method="POST" class="mt-4">
    <div class="mb-3">
        <label>Nombre de la Tienda:</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $datos['nombre_tienda']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Dirección:</label>
        <input type="text" name="direccion" class="form-control" value="<?php echo $datos['direcc_tienda']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Ciudad:</label>
        <input type="text" name="ciudad" class="form-control" value="<?php echo $datos['ciudad']; ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../../includes/footer.php'; ?>