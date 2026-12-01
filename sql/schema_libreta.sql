-- Libreta unificada de personas y contactos.
CREATE TABLE IF NOT EXISTS tm_libreta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(220) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL DEFAULT '',
    apellido VARCHAR(150) NOT NULL DEFAULT '',
    dni VARCHAR(20) NOT NULL DEFAULT '',
    email VARCHAR(180) NOT NULL DEFAULT '',
    telefono VARCHAR(40) NOT NULL DEFAULT '',
    rol VARCHAR(40) NOT NULL DEFAULT 'Contacto',
    origenes VARCHAR(500) NOT NULL DEFAULT '',
    referencias TEXT NULL,
    eliminado TINYINT(1) NOT NULL DEFAULT 0,
    actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_libreta_dni (dni),
    INDEX idx_libreta_email (email),
    INDEX idx_libreta_telefono (telefono)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Conserva la decisión de quitar de la libreta un formulario sin borrar el formulario original.
CREATE TABLE IF NOT EXISTS tm_libreta_exclusiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origen VARCHAR(30) NOT NULL,
    origen_id BIGINT NOT NULL,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_libreta_exclusion (origen, origen_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
