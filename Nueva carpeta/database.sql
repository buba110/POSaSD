-- Base de datos del sistema de cotizaciones

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    empresa VARCHAR(255),
    telefono VARCHAR(50),
    correo VARCHAR(255),
    direccion TEXT,
    rfc VARCHAR(50),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(100),
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio_compra DECIMAL(10,2) DEFAULT 0.00,
    precio_venta DECIMAL(10,2) DEFAULT 0.00,
    utilidad DECIMAL(10,2) GENERATED ALWAYS AS (precio_venta - precio_compra) STORED,
    iva INT DEFAULT 16,
    activo TINYINT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS configuracion (
    id INT PRIMARY KEY,
    folio_actual INT
);
INSERT INTO configuracion (id, folio_actual) VALUES (1, 16307)
ON DUPLICATE KEY UPDATE folio_actual = VALUES(folio_actual);

CREATE TABLE IF NOT EXISTS cotizaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folio INT UNIQUE NOT NULL,
    cliente_id INT,
    subtotal DECIMAL(10,2),
    iva DECIMAL(10,2),
    total DECIMAL(10,2),
    observaciones TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    vigencia_dias INT DEFAULT 7,
    estado ENUM('Pendiente', 'Aprobada', 'Cancelada', 'Re-cotizada') DEFAULT 'Pendiente',
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS cotizacion_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cotizacion_id INT,
    producto VARCHAR(255),
    cantidad DECIMAL(10,2),
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    iva INT,
    total DECIMAL(10,2),
    FOREIGN KEY (cotizacion_id) REFERENCES cotizaciones(id) ON DELETE CASCADE
);