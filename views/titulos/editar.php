<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$titulo = new Titulo($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');
$datos = $titulo->getById($id);
$publicadores = $titulo->getPublicadores();

if ($_POST) {
    $titulo->update($id, $_POST['titulo'], $_POST['precio'], $_POST['id_pub']);
    header("Location: index.php");
}

include '../../includes/header.php';
?>

<h2>Editar Título</h2>
<form action="" method="POST" class="mt-4">
    <div class="mb-3">
        <label>Título del Libro:</label>
        <input type="text" name="titulo" class="form-control" value="<?php echo $datos['titulo']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $datos['precio']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Editorial:</label>
        <select name="id_pub" class="form-select" required>
            <?php while ($row = $publicadores->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?php echo $row['id_pub']; ?>" <?php echo ($row['id_pub'] == $datos['id_pub']) ? 'selected' : ''; ?>>
                    <?php echo $row['nombre_pub']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../../includes/footer.php'; ?>