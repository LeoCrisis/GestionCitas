<?php
// Determine active page
$current = basename($_SERVER['PHP_SELF']);
$folder  = basename(dirname($_SERVER['PHP_SELF']));

function isActive($f, $p) {
    global $folder, $current;
    if (is_array($p)) return $folder === $f && in_array($current, $p) ? 'active' : '';
    return ($folder === $f && $current === $p) || ($folder === '.' && $f === 'root' && $p === $current) ? 'active' : '';
}
function isFolder($f) { global $folder; return $folder === $f ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Medical Center' ?> | Medical Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $assetBase ?? '' ?>assets/css/app.css">
</head>
<body>
<div class="layout">

<!-- ── SIDEBAR ── -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-hospital-fill"></i></div>
        <div class="brand-name">Medical Center</div>
        <div class="brand-sub">Sistema Médico</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Principal</div>
        <a href="<?= $assetBase ?? '' ?>index.php" class="nav-item <?= ($folder === '.' || $folder === 'proyecto_citas') && $current === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-label">Gestión</div>
        <a href="<?= $assetBase ?? '' ?>pacientes/listar.php" class="nav-item <?= $folder === 'pacientes' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Pacientes
        </a>
        <a href="<?= $assetBase ?? '' ?>medicos/listar.php" class="nav-item <?= $folder === 'medicos' ? 'active' : '' ?>">
            <i class="bi bi-person-badge-fill"></i> Médicos
        </a>
        <a href="<?= $assetBase ?? '' ?>citas/listar.php" class="nav-item <?= $folder === 'citas' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check-fill"></i> Citas
        </a>

        <div class="nav-label">Registrar</div>
        <a href="<?= $assetBase ?? '' ?>pacientes/crear.php" class="nav-item">
            <i class="bi bi-person-plus-fill"></i> Nuevo Paciente
        </a>
        <a href="<?= $assetBase ?? '' ?>medicos/crear.php" class="nav-item">
            <i class="bi bi-person-add"></i> Nuevo Médico
        </a>
        <a href="<?= $assetBase ?? '' ?>citas/crear.php" class="nav-item">
            <i class="bi bi-calendar-plus-fill"></i> Nueva Cita
        </a>
    </nav>
    <div class="sidebar-footer">
        <i class="bi bi-shield-check me-1"></i> MySQL · PHP · Bootstrap
    </div>
</aside>

<!-- ── MAIN ── -->
<main class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h4><?= $pageTitle ?? 'Dashboard' ?></h4>
            <p><?= $pageSubtitle ?? 'Sistema de gestión médica' ?></p>
        </div>
        <div>
            <a href="<?= $assetBase ?? '' ?>citas/crear.php" class="btn-main">
                <i class="bi bi-plus-lg"></i> Nueva Cita
            </a>
        </div>
    </div>
    <div class="page-body">
