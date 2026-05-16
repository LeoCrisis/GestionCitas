<?php
include("../config/conexion.php");
$assetBase    = '../';
$pageTitle    = 'Médicos';
$pageSubtitle = 'Personal médico registrado';

$resultado = $conexion->query("SELECT * FROM medicos ORDER BY nombre");
$medicos = [];
if ($resultado) while ($f = $resultado->fetch_assoc()) $medicos[] = $f;
$total = count($medicos);

$msg = $_GET['msg'] ?? '';
include("../includes/sidebar.php");
?>

<?php if ($msg === 'created'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Médico registrado correctamente.</div><?php endif; ?>
<?php if ($msg === 'updated'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Médico actualizado correctamente.</div><?php endif; ?>
<?php if ($msg === 'deleted'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Médico eliminado.</div><?php endif; ?>

<div class="stats-grid" style="grid-template-columns:repeat(1,240px)">
    <div class="stat-card green">
        <div class="stat-icon green"><i class="bi bi-person-badge-fill"></i></div>
        <div class="stat-num" style="color:var(--accent)"><?= $total ?></div>
        <div class="stat-label">Médicos Activos</div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="bi bi-person-badge-fill"></i> Lista de Médicos</h6>
        <a href="crear.php" class="btn-main" style="font-size:12px;padding:7px 14px"><i class="bi bi-plus"></i> Nuevo</a>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Médico</th><th>Especialidad</th><th class="text-end" style="padding-right:20px">Acciones</th></tr>
        </thead>
        <tbody>
        <?php if ($total === 0): ?>
            <tr><td colspan="4"><div class="empty"><i class="bi bi-person-badge"></i><p>No hay médicos registrados.</p></div></td></tr>
        <?php else: foreach ($medicos as $i => $m): ?>
            <tr>
                <td style="color:var(--text-muted);font-size:12px"><?= $i+1 ?></td>
                <td><span class="av av-green"><?= strtoupper(substr($m['nombre'],0,1)) ?></span><strong>Dr(a). <?= htmlspecialchars($m['nombre']) ?></strong></td>
                <td><span class="badge-pill badge-blue"><?= htmlspecialchars($m['especialidad']) ?></span></td>
                <td style="text-align:right;padding-right:16px">
                    <a href="editar.php?id=<?= $m['id_medico'] ?>" class="btn-edit me-1"><i class="bi bi-pencil"></i> Editar</a>
                    <a href="eliminar.php?id=<?= $m['id_medico'] ?>" class="btn-del" onclick="return confirm('¿Eliminar al Dr. <?= htmlspecialchars($m['nombre']) ?>?')"><i class="bi bi-trash"></i> Eliminar</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
