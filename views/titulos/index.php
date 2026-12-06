<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$titulo = new Titulo($db);
$stmt = $titulo->getAll();

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Listado de Títulos</h2>
    <a href="crear.php" class="btn btn-success">Nuevo Título</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Precio</th>
            <th>Editorial</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?php echo $row['id_titulo']; ?></td>
            <td><?php echo $row['titulo']; ?></td>
            <td>$<?php echo $row['precio']; ?></td>
            <td><?php echo $row['nombre_pub'] ? $row['nombre_pub'] : 'Sin editorial'; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $row['id_titulo']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="eliminar.php?id=<?php echo $row['id_titulo']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>