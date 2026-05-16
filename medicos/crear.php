<?php
include("../config/conexion.php");

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre       = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');

    if (!$nombre)       $errores[] = 'El nombre es obligatorio.';
    if (!$especialidad) $errores[] = 'La especialidad es obligatoria.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("INSERT INTO medicos (nombre, especialidad) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $especialidad);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=created");
            exit;
        } else {
            $errores[] = 'Error al guardar: ' . $conexion->error;
        }
    }
}

$assetBase    = '../';
$pageTitle    = 'Nuevo Médico';
$pageSubtitle = 'Registrar un nuevo médico en el sistema';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon" style="background:var(--accent-light);color:var(--accent)"><i class="bi bi-person-add"></i></div>
        <div>
            <h5>Nuevo Médico</h5>
            <p>Complete los datos del profesional médico</p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Nombre completo *</label>
                <input type="text" name="nombre" class="field-input" placeholder="Ej: Laura Gómez Restrepo" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Especialidad *</label>
                <input type="text" name="especialidad" class="field-input" placeholder="Ej: Cardiología, Pediatría, Neurología..." value="<?= htmlspecialchars($_POST['especialidad'] ?? '') ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Guardar Médico</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
