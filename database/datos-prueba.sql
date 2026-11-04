-- Datos de prueba para ver la búsqueda funcionando
-- Se importa después de petconnect.sql (opcional)
-- La contraseña de los usuarios de prueba es: prueba123

USE petconnect;

-- Usuarios de prueba
INSERT INTO usuarios (nombre, correo, telefono, password_hash) VALUES
    ('Ana Rodríguez', 'ana@prueba.com',    '88881111', '$2y$10$PwjBoyRZMoT5AD32x6RXdepuBKN1qrp5CJ5qjaMBOWXdpkBc4R5h2'),
    ('Luis Mora',     'luis@prueba.com',   '88882222', '$2y$10$PwjBoyRZMoT5AD32x6RXdepuBKN1qrp5CJ5qjaMBOWXdpkBc4R5h2'),
    ('María Jiménez', 'maria@prueba.com',  '88883333', '$2y$10$PwjBoyRZMoT5AD32x6RXdepuBKN1qrp5CJ5qjaMBOWXdpkBc4R5h2');

-- Mascotas de prueba
-- id_tipo: 1 Perro, 2 Gato, 3 Ave, 4 Otro
INSERT INTO mascotas (id_tipo, nombre, raza, color, sexo, tamano, caracteristicas) VALUES
    (1, 'Max',   'Labrador', 'Amarillo', 'Macho',       'Grande',  'Collar rojo con placa. Muy amigable.'),
    (1, NULL,    'Labrador', 'Amarillo', 'Macho',       'Grande',  'Tenía un collar rojo, sin placa.'),
    (2, 'Luna',  'Mestiza',  'Gris',     'Hembra',      'Pequeño', 'Ojos verdes, mancha blanca en el pecho.'),
    (2, NULL,    'Mestiza',  'Gris',     'Desconocido', 'Pequeño', 'Gato gris muy tímido.'),
    (1, 'Rocky', 'Zaguate',  'Negro',    'Macho',       'Grande',  'Oreja izquierda caída, cola corta.'),
    (1, NULL,    'Zaguate',  'Negro',    'Hembra',      'Mediano', 'Perrita negra con patas blancas.'),
    (3, 'Kiwi',  'Perico',   'Verde',    'Desconocido', 'Pequeño', 'Perico verde, dice "hola".');

-- Reportes de prueba
-- id_ubicacion: ver la tabla ubicaciones (10 Santo Domingo, 11 San Pablo, 2 Curridabat,
-- 3 Montes de Oca, 5 Grecia, 8 Paraíso, 12 Liberia)
INSERT INTO reportes (id_usuario, id_mascota, id_ubicacion, tipo_reporte, fecha_evento) VALUES
    (1, 1, 10, 'perdida',    '2026-10-28'),
    (2, 2, 11, 'encontrada', '2026-10-30'),
    (3, 3, 2,  'perdida',    '2026-10-25'),
    (2, 4, 3,  'encontrada', '2026-10-27'),
    (1, 5, 5,  'perdida',    '2026-10-20'),
    (3, 6, 8,  'encontrada', '2026-10-31'),
    (2, 7, 12, 'perdida',    '2026-10-18');
