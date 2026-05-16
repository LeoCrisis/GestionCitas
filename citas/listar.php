<?php
include("../config/conexion.php");
$assetBase    = '../';
$pageTitle    = 'Citas Médicas';
$pageSubtitle = 'Agenda de citas del sistema';

$query = "SELECT c.id_cita, p.nombre AS paciente, m.nombre AS medico, m.especialidad,
                 c.fecha, c.hora, c.estado
          FROM citas c
          LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente
          LEFT JOIN medicos   m ON c.id_medico   = m.id_medico
          ORDER BY c.fecha DESC, c.hora DESC";
$res   = $conexion->query($query);
$citas = [];
if ($res) while ($f = $res->fetch_assoc()) $citas[] = $f;
$total = count($citas);

function badgeClass($estado) {
    $e = strtolower($estado);
    if (str_contains($e,'pendiente'))                          return 'badge-orange';
    if (str_contains($e,'cancel'))                             return 'badge-red';
    if (str_contains($e,'confirm') || str_contains($e,'complet')) return 'badge-green';
    return 'badge-gray';
}

$msg = $_GET['msg'] ?? '';
include("../includes/sidebar.php");
?>

<?php if ($msg === 'created'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Cita agendada correctamente.</div><?php endif; ?>
<?php if ($msg === 'updated'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Cita actualizada correctamente.</div><?php endif; ?>
<?php if ($msg === 'deleted'): ?><div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> Cita eliminada.</div><?php endif; ?>

<div class="stats-grid" style="grid-template-columns:repeat(1,240px)">
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="bi bi-calendar2-check-fill"></i></div>
        <div class="stat-num" style="color:var(--warning)"><?= $total ?></div>
        <div class="stat-label">Citas Registradas</div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="bi bi-calendar2-check-fill"></i> Agenda de Citas</h6>
        <a href="crear.php" class="btn-main" style="font-size:12px;padding:7px 14px"><i class="bi bi-plus"></i> Nueva Cita</a>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Paciente</th><th>Médico</th><th>Especialidad</th><th>Fecha</th><th>Hora</th><th>Estado</th><th style="padding-right:20px;text-align:right">Acciones</th></tr>
        </thead>
        <tbody>
        <?php if ($total === 0): ?>
            <tr><td colspan="8"><div class="empty"><i class="bi bi-calendar-x"></i><p>No hay citas registradas.</p></div></td></tr>
        <?php else: foreach ($citas as $i => $c): ?>
            <tr>
                <td style="color:var(--text-muted);font-size:12px"><?= $i+1 ?></td>
                <td><span class="av av-blue"><?= strtoupper(substr($c['paciente'] ?: 'X',0,1)) ?></span><?= htmlspecialchars($c['paciente'] ?: 'Sin paciente') ?></td>
                <td><span class="av av-green"><?= strtoupper(substr($c['medico'] ?: 'X',0,1)) ?></span>Dr(a). <?= htmlspecialchars($c['medico'] ?: 'Sin médico') ?></td>
                <td><span class="badge-pill badge-blue"><?= htmlspecialchars($c['especialidad'] ?: '—') ?></span></td>
                <td><?= htmlspecialchars($c['fecha']) ?></td>
                <td><?= substr($c['hora'],0,5) ?></td>
                <td><span class="badge-pill <?= badgeClass($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                <td style="text-align:right;padding-right:16px">
                    <a href="editar.php?id=<?= $c['id_cita'] ?>" class="btn-edit me-1"><i class="bi bi-pencil"></i> Editar</a>
                    <a href="eliminar.php?id=<?= $c['id_cita'] ?>" class="btn-del" onclick="return confirm('¿Eliminar esta cita?')"><i class="bi bi-trash"></i> Eliminar</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
