<?php
include("../config/conexion.php");

$errores = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $documento = trim($_POST['documento'] ?? '');

    if (!$nombre)    $errores[] = 'El nombre es obligatorio.';
    if (!$telefono)  $errores[] = 'El teléfono es obligatorio.';
    if (!$documento) $errores[] = 'El documento es obligatorio.';

    if (empty($errores)) {
        $stmt = $conexion->prepare("INSERT INTO pacientes (nombre, telefono, documento) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $telefono, $documento);
        if ($stmt->execute()) {
            header("Location: listar.php?msg=created");
            exit;
        } else {
            $errores[] = 'Error al guardar: ' . $conexion->error;
        }
    }
}

$assetBase    = '../';
$pageTitle    = 'Nuevo Paciente';
$pageSubtitle = 'Registrar un nuevo paciente en el sistema';
include("../includes/sidebar.php");
?>

<?php foreach ($errores as $e): ?>
<div class="flash flash-err"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon"><i class="bi bi-person-plus-fill"></i></div>
        <div>
            <h5>Nuevo Paciente</h5>
            <p>Complete todos los campos requeridos</p>
        </div>
    </div>
    <div class="form-card-body">
        <form method="POST">
            <div class="field-group">
                <label class="field-label">Nombre completo *</label>
                <input type="text" name="nombre" class="field-input" placeholder="Ej: Juan Andrés Pérez" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Teléfono *</label>
                <input type="text" name="telefono" class="field-input" placeholder="Ej: 300 123 4567" value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>" required>
            </div>
            <div class="field-group">
                <label class="field-label">Número de documento *</label>
                <input type="text" name="documento" class="field-input" placeholder="Ej: 1045678901" value="<?= htmlspecialchars($_POST['documento'] ?? '') ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-main"><i class="bi bi-check-lg"></i> Guardar Paciente</button>
                <a href="listar.php" class="btn-ghost"><i class="bi bi-arrow-left"></i> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
