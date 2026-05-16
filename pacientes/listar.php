<?php
include("../config/conexion.php");
$assetBase = '../';
$pageTitle    = 'Pacientes';
$pageSubtitle = 'Listado de pacientes registrados';

$resultado = $conexion->query("SELECT * FROM pacientes ORDER BY nombre");
$pacientes = [];
if ($resultado) while ($f = $resultado->fetch_assoc()) $pacientes[] = $f;
$total = count($pacientes);

$msg = $_GET['msg'] ?? '';
include("../includes/sidebar.php");
?>

<?php if ($msg === 'created'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Paciente registrado correctamente.</div><?php endif; ?>
<?php if ($msg === 'updated'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Paciente actualizado correctamente.</div><?php endif; ?>
<?php if ($msg === 'deleted'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Paciente eliminado.</div><?php endif; ?>

<div class="stats-grid" style="grid-template-columns:repeat(1,240px)">
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
        <div class="stat-num" style="color:var(--primary)"><?= $total ?></div>
        <div class="stat-label">Pacientes Registrados</div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="bi bi-people-fill"></i> Lista de Pacientes</h6>
        <a href="crear.php" class="btn-main" style="font-size:12px;padding:7px 14px"><i class="bi bi-plus"></i> Nuevo</a>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Paciente</th><th>Teléfono</th><th>Documento</th><th class="text-end" style="padding-right:20px">Acciones</th></tr>
        </thead>
        <tbody>
        <?php if ($total === 0): ?>
            <tr><td colspan="5"><div class="empty"><i class="bi bi-people"></i><p>No hay pacientes registrados.</p></div></td></tr>
        <?php else: foreach ($pacientes as $i => $p): ?>
            <tr>
                <td style="color:var(--text-muted);font-size:12px"><?= $i+1 ?></td>
                <td><span class="av av-blue"><?= strtoupper(substr($p['nombre'],0,1)) ?></span><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                <td><?= htmlspecialchars($p['telefono']) ?></td>
                <td><span class="badge-pill badge-gray"><?= htmlspecialchars($p['documento']) ?></span></td>
                <td style="text-align:right;padding-right:16px">
                    <a href="editar.php?id=<?= $p['id_paciente'] ?>" class="btn-edit me-1"><i class="bi bi-pencil"></i> Editar</a>
                    <a href="eliminar.php?id=<?= $p['id_paciente'] ?>" class="btn-del" onclick="return confirm('¿Eliminar a <?= htmlspecialchars($p['nombre']) ?>?')"><i class="bi bi-trash"></i> Eliminar</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
