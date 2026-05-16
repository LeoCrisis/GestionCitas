<?php
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$errores = [];

// Load existing record
$res = $conexion->prepare("SELECT * FROM pacientes WHERE id_paciente = ?");
$res->bind_param("i", $id);
$res->execute();
$paciente = $res->get_result()->fetch_assoc();
if (!$paciente) { header("Location: listar.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $documento = trim($_POST['documento'] ?? '');

    if (!$nombre)    $errores[] = 'El nombre es obligatorio.';
    if (!$telefono)  $errores[] = 'El teléfono es obligatorio.';
    if (!$documento) $errores[] = 'El documento es obligatorio.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("UPDATE pacientes SET nombre=?, telefono=?, documento=? WHERE id_paciente=?");
        $stmt->bind_param("sssi", $nombre, $telefono, $documento, $id);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=updated");
            exit;
        } else {
            $errores[] = 'Error al actualizar: ' . $conexion->error;
        }
    }
    // Keep posted values on error
    $paciente['nombre']    = $nombre;
    $paciente['telefono']  = $telefono;
    $paciente['documento'] = $documento;
}

$assetBase    = '../';
$pageTitle    = 'Editar Paciente';
$pageSubtitle = 'Modificar datos del paciente';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon" style="background:#fff4e0;color:var(--warning)"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h5>Editar Paciente</h5>
            <p>Modifica los datos de <strong><?= htmlspecialchars($paciente['nombre']) ?></strong></p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Nombre completo *</label>
                <input type="text" name="nombre" class="field-input" value="<?= htmlspecialchars($paciente['nombre']) ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Teléfono *</label>
                <input type="text" name="telefono" class="field-input" value="<?= htmlspecialchars($paciente['telefono']) ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Número de documento *</label>
                <input type="text" name="documento" class="field-input" value="<?= htmlspecialchars($paciente['documento']) ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Actualizar</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
