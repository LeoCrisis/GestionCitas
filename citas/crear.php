<?php
include("../config/conexion.php");

$errores = [];

// Load patients and doctors for selects
$pacientes = [];
$res = $conexion->query("SELECT id_paciente, nombre FROM pacientes ORDER BY nombre");
if ($res) while ($f = $res->fetch_assoc()) $pacientes[] = $f;

$medicos = [];
$res = $conexion->query("SELECT id_medico, nombre, especialidad FROM medicos ORDER BY nombre");
if ($res) while ($f = $res->fetch_assoc()) $medicos[] = $f;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = intval($_POST['id_paciente'] ?? 0);
    $id_medico   = intval($_POST['id_medico'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $hora        = trim($_POST['hora'] ?? '');
    $estado      = trim($_POST['estado'] ?? 'Pendiente');

    if (!$id_paciente) $errores[] = 'Selecciona un paciente.';
    if (!$id_medico)   $errores[] = 'Selecciona un médico.';
    if (!$fecha)       $errores[] = 'La fecha es obligatoria.';
    if (!$hora)        $errores[] = 'La hora es obligatoria.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("INSERT INTO citas (id_paciente, id_medico, fecha, hora, estado) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_paciente, $id_medico, $fecha, $hora, $estado);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=created");
            exit;
        } else {
            $errores[] = 'Error al guardar: ' . $conexion->error;
        }
    }
}

$assetBase    = '../';
$pageTitle    = 'Nueva Cita';
$pageSubtitle = 'Agendar una nueva cita médica';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<?php if (empty($pacientes)): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-triangle-fill"></i> No hay pacientes registrados. <a href="../pacientes/crear.php">Registra un paciente primero.</a></div>
<?php endif; ?>
<?php if (empty($medicos)): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-triangle-fill"></i> No hay médicos registrados. <a href="../medicos/crear.php">Registra un médico primero.</a></div>
<?php endif; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon" style="background:var(--warning-light);color:var(--warning)"><i class="bi bi-calendar-plus-fill"></i></div>
        <div>
            <h5>Nueva Cita Médica</h5>
            <p>Complete todos los campos para agendar la cita</p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Paciente *</label>
                <select name="id_paciente" class="field-input" required>
                    <option value="">— Seleccionar paciente —</option>
                    <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['id_paciente'] ?>" <?= (($_POST['id_paciente'] ?? '') == $p['id_paciente']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field-group">
                <label class="field-label">Médico *</label>
                <select name="id_medico" class="field-input" required>
                    <option value="">— Seleccionar médico —</option>
                    <?php foreach ($medicos as $m): ?>
                    <option value="<?= $m['id_medico'] ?>" <?= (($_POST['id_medico'] ?? '') == $m['id_medico']) ? 'selected' : '' ?>>
                        Dr(a). <?= htmlspecialchars($m['nombre']) ?> — <?= htmlspecialchars($m['especialidad']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="field-group">
                    <label class="field-label">Fecha *</label>
                    <input type="date" name="fecha" class="field-input" value="<?= htmlspecialchars($_POST['fecha'] ?? '') ?>" required>
                </div>
                <div class="field-group">
                    <label class="field-label">Hora *</label>
                    <input type="time" name="hora" class="field-input" value="<?= htmlspecialchars($_POST['hora'] ?? '') ?>" required>
                </div>
            </div>
            <div class="field-group">
                <label class="field-label">Estado</label>
                <select name="estado" class="field-input">
                    <?php foreach (['Pendiente','Confirmada','Completada','Cancelada'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= (($_POST['estado'] ?? 'Pendiente') === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Agendar Cita</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
