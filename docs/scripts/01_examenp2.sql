-- Tabla: Datos de Muebles
CREATE TABLE DatosMuebles (
    id_mueble INT AUTO_INCREMENT PRIMARY KEY,
    tipo_mueble VARCHAR(50) NOT NULL,
    material VARCHAR(50),
    color VARCHAR(20),
    precio DECIMAL(10, 2),
    cantidad_stock INT
);

-- Caso de uso para Datos de Muebles
-- Registra información sobre muebles, incluyendo tipo, material, color, precio y cantidad en stock.

