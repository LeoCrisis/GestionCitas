<?php
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$errores = [];

$res = $conexion->prepare("SELECT * FROM citas WHERE id_cita = ?");
$res->bind_param("i", $id);
$res->execute();
$cita = $res->get_result()->fetch_assoc();
if (!$cita) { header("Location: listar.php"); exit; }

$pacientes = [];
$r = $conexion->query("SELECT id_paciente, nombre FROM pacientes ORDER BY nombre");
if ($r) while ($f = $r->fetch_assoc()) $pacientes[] = $f;

$medicos = [];
$r = $conexion->query("SELECT id_medico, nombre, especialidad FROM medicos ORDER BY nombre");
if ($r) while ($f = $r->fetch_assoc()) $medicos[] = $f;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_paciente = intval($_POST['id_paciente'] ?? 0);
    $id_medico   = intval($_POST['id_medico'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $hora        = trim($_POST['hora'] ?? '');
    $estado      = trim($_POST['estado'] ?? '');

    if (!$id_paciente) $errores[] = 'Selecciona un paciente.';
    if (!$id_medico)   $errores[] = 'Selecciona un médico.';
    if (!$fecha)       $errores[] = 'La fecha es obligatoria.';
    if (!$hora)        $errores[] = 'La hora es obligatoria.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("UPDATE citas SET id_paciente=?, id_medico=?, fecha=?, hora=?, estado=? WHERE id_cita=?");
        $stmt->bind_param("iisssi", $id_paciente, $id_medico, $fecha, $hora, $estado, $id);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=updated");
            exit;
        } else {
            $errores[] = 'Error al actualizar: ' . $conexion->error;
        }
    }
    $cita['id_paciente'] = $id_paciente;
    $cita['id_medico']   = $id_medico;
    $cita['fecha']       = $fecha;
    $cita['hora']        = $hora;
    $cita['estado']      = $estado;
}

$assetBase    = '../';
$pageTitle    = 'Editar Cita';
$pageSubtitle = 'Modificar cita médica';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon" style="background:#fff4e0;color:var(--warning)"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h5>Editar Cita #<?= $id ?></h5>
            <p>Modifica los datos de la cita médica</p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Paciente *</label>
                <select name="id_paciente" class="field-input" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['id_paciente'] ?>" <?= $cita['id_paciente'] == $p['id_paciente'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field-group">
                <label class="field-label">Médico *</label>
                <select name="id_medico" class="field-input" required>
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($medicos as $m): ?>
                    <option value="<?= $m['id_medico'] ?>" <?= $cita['id_medico'] == $m['id_medico'] ? 'selected' : '' ?>>
                        Dr(a). <?= htmlspecialchars($m['nombre']) ?> — <?= htmlspecialchars($m['especialidad']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="field-group">
                    <label class="field-label">Fecha *</label>
                    <input type="date" name="fecha" class="field-input" value="<?= htmlspecialchars($cita['fecha']) ?>" required>
                </div>
                <div class="field-group">
                    <label class="field-label">Hora *</label>
                    <input type="time" name="hora" class="field-input" value="<?= substr($cita['hora'],0,5) ?>" required>
                </div>
            </div>
            <div class="field-group">
                <label class="field-label">Estado</label>
                <select name="estado" class="field-input">
                    <?php foreach (['Pendiente','Confirmada','Completada','Cancelada'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $cita['estado'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Actualizar Cita</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
