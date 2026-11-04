-- Base de datos de PetConnect

CREATE DATABASE IF NOT EXISTS petconnect
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE petconnect;

-- Usuarios
CREATE TABLE usuarios (
    id_usuario      INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    correo          VARCHAR(150) NOT NULL UNIQUE,
    telefono        VARCHAR(20)  NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    fecha_registro  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tipos de animal
CREATE TABLE tipos_animal (
    id_tipo  INT AUTO_INCREMENT PRIMARY KEY,
    nombre   VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Ubicaciones
CREATE TABLE ubicaciones (
    id_ubicacion  INT AUTO_INCREMENT PRIMARY KEY,
    provincia     VARCHAR(50) NOT NULL,
    canton        VARCHAR(80) NOT NULL,
    UNIQUE (provincia, canton)
) ENGINE=InnoDB;

-- Mascotas
CREATE TABLE mascotas (
    id_mascota       INT AUTO_INCREMENT PRIMARY KEY,
    id_tipo          INT          NOT NULL,
    nombre           VARCHAR(60)  NULL,
    raza             VARCHAR(80)  NULL,
    color            VARCHAR(40)  NOT NULL,
    sexo             ENUM('Macho', 'Hembra', 'Desconocido') NOT NULL DEFAULT 'Desconocido',
    tamano           ENUM('Pequeño', 'Mediano', 'Grande') NULL,
    caracteristicas  TEXT         NULL,
    FOREIGN KEY (id_tipo) REFERENCES tipos_animal (id_tipo)
) ENGINE=InnoDB;

-- Reportes de mascotas perdidas y encontradas
CREATE TABLE reportes (
    id_reporte         INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario         INT          NOT NULL,
    id_mascota         INT          NOT NULL,
    id_ubicacion       INT          NOT NULL,
    tipo_reporte       ENUM('perdida', 'encontrada') NOT NULL,
    fecha_evento       DATE         NOT NULL,
    direccion_detalle  VARCHAR(255) NULL,
    ruta_foto          VARCHAR(255) NULL,
    estado             ENUM('activo', 'resuelto', 'cerrado') NOT NULL DEFAULT 'activo',
    fecha_publicacion  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario)   REFERENCES usuarios (id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_mascota)   REFERENCES mascotas (id_mascota) ON DELETE CASCADE,
    FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones (id_ubicacion)
) ENGINE=InnoDB;

-- Índices para la búsqueda
CREATE INDEX idx_mascotas_filtros ON mascotas (id_tipo, color, sexo, tamano);
CREATE INDEX idx_reportes_busqueda ON reportes (tipo_reporte, estado, id_ubicacion);

-- Datos iniciales
INSERT INTO tipos_animal (nombre) VALUES
    ('Perro'), ('Gato'), ('Ave'), ('Otro');

INSERT INTO ubicaciones (provincia, canton) VALUES
    ('San José', 'San José'), ('San José', 'Curridabat'), ('San José', 'Montes de Oca'),
    ('Alajuela', 'Alajuela'), ('Alajuela', 'Grecia'),
    ('Cartago', 'Cartago'), ('Cartago', 'La Unión'), ('Cartago', 'Paraíso'),
    ('Heredia', 'Heredia'), ('Heredia', 'Santo Domingo'), ('Heredia', 'San Pablo'),
    ('Guanacaste', 'Liberia'),
    ('Puntarenas', 'Puntarenas'), ('Puntarenas', 'Esparza'),
    ('Limón', 'Limón');