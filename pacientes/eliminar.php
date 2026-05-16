<?php
include("../config/conexion.php");
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexion->prepare("DELETE FROM pacientes WHERE id_paciente = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: listar.php?msg=deleted");
exit;
