<?php
include("../config/conexion.php");
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: listar.php?msg=deleted");
exit;
