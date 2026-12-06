<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tienda = new Tienda($db);
$stmt = $tienda->getAll();

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Listado de Tiendas</h2>
    <a href="crear.php" class="btn btn-success">Nueva Tienda</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?php echo $row['id_tienda']; ?></td>
            <td><?php echo $row['nombre_tienda']; ?></td>
            <td><?php echo $row['direcc_tienda']; ?></td>
            <td><?php echo $row['ciudad']; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $row['id_tienda']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="eliminar.php?id=<?php echo $row['id_tienda']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar esta tienda?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>