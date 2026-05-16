-- ============================================================
--  Medical Center — Base de datos completa
--  Motor: MySQL 5.7+ / MariaDB 10.3+
--  Pasos: 1) Importar este archivo en phpMyAdmin o MySQL CLI
--         2) Configurar config/conexion.php con tus credenciales
-- ============================================================

CREATE DATABASE IF NOT EXISTS clinica
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE clinica;

-- ── PACIENTES ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS pacientes (
    id_paciente INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    telefono    VARCHAR(20)  NOT NULL,
    documento   VARCHAR(20)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── MÉDICOS ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS medicos (
    id_medico    INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── CITAS ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS citas (
    id_cita     INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico   INT NOT NULL,
    fecha       DATE        NOT NULL,
    hora        TIME        NOT NULL,
    estado      VARCHAR(50) NOT NULL DEFAULT 'Pendiente',
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id_paciente) ON DELETE CASCADE,
    FOREIGN KEY (id_medico)   REFERENCES medicos(id_medico)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── DATOS DE EJEMPLO ───────────────────────────────────────
INSERT INTO pacientes (nombre, telefono, documento) VALUES
  ('Juan David Ramírez',      '300 123 4567', '1045612301'),
  ('María Fernanda Díaz',     '311 987 6543', '1023456789'),
  ('Carlos Esteban López',    '315 456 7890', '71234567'),
  ('Sofía Alejandra Muñoz',   '320 321 0987', '1001234567'),
  ('Rodrigo Emilio Castillo', '313 654 3210', '19876543');

INSERT INTO medicos (nombre, especialidad) VALUES
  ('Laura Gómez Restrepo',   'Cardiología'),
  ('Andrés Ospina Morales',  'Pediatría'),
  ('Valentina Torres Ríos',  'Neurología'),
  ('Santiago Herrera Pérez', 'Dermatología'),
  ('Camila Vargas Duque',    'Ginecología');

INSERT INTO citas (id_paciente, id_medico, fecha, hora, estado) VALUES
  (1, 1, '2026-05-20', '09:00:00', 'Confirmada'),
  (2, 3, '2026-05-21', '10:30:00', 'Pendiente'),
  (3, 4, '2026-05-22', '08:00:00', 'Pendiente'),
  (4, 5, '2026-05-23', '14:00:00', 'Confirmada'),
  (5, 1, '2026-05-24', '11:00:00', 'Pendiente'),
  (1, 2, '2026-05-27', '16:00:00', 'Pendiente'),
  (2, 4, '2026-05-28', '09:30:00', 'Cancelada');
