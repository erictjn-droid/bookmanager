<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$titulo = new Titulo($db);
$publicadores = $titulo->getPublicadores();

if ($_POST) {
    // valido que el precio no sea negativo
    if($_POST['precio'] < 0) {
        $error = "El precio no puede ser negativo.";
    } else {
        $titulo->create($_POST['titulo'], $_POST['precio'], $_POST['id_pub']);
        header("Location: index.php");
    }
}

include '../../includes/header.php';
?>

<h2>Crear Título</h2>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form action="" method="POST" class="mt-4">
    <div class="mb-3">
        <label>Título del Libro:</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Editorial:</label>
        <select name="id_pub" class="form-select" required>
            <option value="">Seleccione...</option>
            <?php while ($row = $publicadores->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?php echo $row['id_pub']; ?>"><?php echo $row['nombre_pub']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../../includes/footer.php'; ?>