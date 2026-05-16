<?php
include("../config/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: listar.php"); exit; }

$errores = [];

$res = $conexion->prepare("SELECT * FROM medicos WHERE id_medico = ?");
$res->bind_param("i", $id);
$res->execute();
$medico = $res->get_result()->fetch_assoc();
if (!$medico) { header("Location: listar.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre       = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');

    if (!$nombre)       $errores[] = 'El nombre es obligatorio.';
    if (!$especialidad) $errores[] = 'La especialidad es obligatoria.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("UPDATE medicos SET nombre=?, especialidad=? WHERE id_medico=?");
        $stmt->bind_param("ssi", $nombre, $especialidad, $id);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=updated");
            exit;
        } else {
            $errores[] = 'Error al actualizar: ' . $conexion->error;
        }
    }
    $medico['nombre']       = $nombre;
    $medico['especialidad'] = $especialidad;
}

$assetBase    = '../';
$pageTitle    = 'Editar Médico';
$pageSubtitle = 'Modificar datos del médico';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon" style="background:#fff4e0;color:var(--warning)"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h5>Editar Médico</h5>
            <p>Modifica los datos de <strong>Dr(a). <?= htmlspecialchars($medico['nombre']) ?></strong></p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Nombre completo *</label>
                <input type="text" name="nombre" class="field-input" value="<?= htmlspecialchars($medico['nombre']) ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Especialidad *</label>
                <input type="text" name="especialidad" class="field-input" value="<?= htmlspecialchars($medico['especialidad']) ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Actualizar</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
