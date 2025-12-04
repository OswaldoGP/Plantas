<?php 
require_once "php/conexion.php";
$c = conexion();

$sql = "CALL sp_mostrar_plantas()";
$r = mysqli_query($c, $sql);
?>

<div class="table-responsive">
<table class="table table-hover">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Precio</th>
    <th>Stock</th>
    <th>Acciones</th>
</tr>
</thead>

<tbody>
<?php while($p = mysqli_fetch_assoc($r)): ?>
<tr>
    <td><?= $p['id_planta'] ?></td>
    <td><?= htmlspecialchars($p['nombre']) ?></td>
    <td><?= htmlspecialchars($p['tipo']) ?></td>
    <td>$<?= number_format($p['precio'], 2) ?></td>
    <td><span class="badge bg-<?= $p['stock'] > 50 ? "success" : "warning" ?>">
        <?= $p['stock'] ?> unidades
    </span></td>

    <td>
        <button class="btn btn-warning btn-sm" onclick="obtenerDatos(<?= $p['id_planta'] ?>)">
            <i class="fas fa-edit"></i>
        </button>

        <button class="btn btn-danger btn-sm" onclick="eliminarPlanta(<?= $p['id_planta'] ?>)">
            <i class="fas fa-trash"></i>
        </button>
    </td>
</tr>
<?php endwhile; ?>
</tbody>

</table>
</div>

<?php mysqli_close($c); ?>
