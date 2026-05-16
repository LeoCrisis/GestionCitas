<?php
include("config/conexion.php");
$assetBase = '';
$pageTitle = 'Dashboard';
$pageSubtitle = 'Resumen general del sistema médico';

$totalPacientes = $conexion->query("SELECT COUNT(*) FROM pacientes")->fetch_row()[0] ?? 0;
$totalMedicos   = $conexion->query("SELECT COUNT(*) FROM medicos")->fetch_row()[0] ?? 0;
$totalCitas     = $conexion->query("SELECT COUNT(*) FROM citas")->fetch_row()[0] ?? 0;

$citas_recientes = $conexion->query("
    SELECT c.id_cita, p.nombre AS paciente, m.nombre AS medico, m.especialidad, c.fecha, c.hora, c.estado
    FROM citas c
    LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente
    LEFT JOIN medicos m   ON c.id_medico   = m.id_medico
    ORDER BY c.fecha DESC, c.hora DESC LIMIT 5
");

include("includes/sidebar.php");
?>

<!-- Hero -->
<div class="hero-section">
    <div>
        <div class="hero-title">Bienvenido al Sistema Médico</div>
        <div class="hero-sub">Gestión integral de pacientes, médicos y citas en un solo lugar.</div>
        <div class="hero-actions">
            <a href="pacientes/listar.php" class="btn-hero-white"><i class="bi bi-people-fill"></i> Ver Pacientes</a>
            <a href="medicos/listar.php"   class="btn-hero-outline"><i class="bi bi-person-badge-fill"></i> Ver Médicos</a>
            <a href="citas/crear.php"      class="btn-hero-outline"><i class="bi bi-calendar-plus-fill"></i> Nueva Cita</a>
        </div>
    </div>
    <div class="hero-img"><i class="bi bi-hospital"></i></div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
        <div class="stat-num" style="color:var(--primary)"><?= $totalPacientes ?></div>
        <div class="stat-label">Pacientes Registrados</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green"><i class="bi bi-person-badge-fill"></i></div>
        <div class="stat-num" style="color:var(--accent)"><?= $totalMedicos ?></div>
        <div class="stat-label">Médicos Activos</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="bi bi-calendar2-check-fill"></i></div>
        <div class="stat-num" style="color:var(--warning)"><?= $totalCitas ?></div>
        <div class="stat-label">Citas Agendadas</div>
    </div>
</div>

<!-- Últimas citas -->
<div class="table-card">
    <div class="table-card-header">
        <h6><i class="bi bi-calendar2-check-fill"></i> Últimas Citas</h6>
        <a href="citas/crear.php" class="btn-main" style="font-size:12px;padding:7px 14px"><i class="bi bi-plus"></i> Agendar</a>
    </div>
    <table>
        <thead>
            <tr><th>Paciente</th><th>Médico</th><th>Especialidad</th><th>Fecha</th><th>Hora</th><th>Estado</th></tr>
        </thead>
        <tbody>
        <?php if ($citas_recientes && $citas_recientes->num_rows > 0):
            while ($c = $citas_recientes->fetch_assoc()): ?>
            <tr>
                <td><span class="av av-blue"><?= strtoupper(substr($c['paciente'],0,1)) ?></span><?= htmlspecialchars($c['paciente'] ?: 'Sin paciente') ?></td>
                <td><span class="av av-green"><?= strtoupper(substr($c['medico'],0,1)) ?></span><?= htmlspecialchars($c['medico'] ?: 'Sin médico') ?></td>
                <td><span class="badge-pill badge-blue"><?= htmlspecialchars($c['especialidad']) ?></span></td>
                <td><?= htmlspecialchars($c['fecha']) ?></td>
                <td><?= substr($c['hora'],0,5) ?></td>
                <td>
                <?php
                    $e = strtolower($c['estado']);
                    $cls = str_contains($e,'pendiente') ? 'badge-orange' : (str_contains($e,'cancel') ? 'badge-red' : (str_contains($e,'confirm') || str_contains($e,'complet') ? 'badge-green' : 'badge-gray'));
                ?>
                <span class="badge-pill <?= $cls ?>"><?= htmlspecialchars($c['estado']) ?></span>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6"><div class="empty"><i class="bi bi-calendar-x"></i><p>No hay citas aún.</p></div></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("includes/footer.php"); ?>
