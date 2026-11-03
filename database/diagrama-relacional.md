# Diagrama relacional de PetConnect

Tablas de PetConnect y sus relaciones. Script: [`petconnect.sql`](petconnect.sql).

```mermaid
erDiagram
    usuarios ||--o{ reportes : "publica"
    tipos_animal ||--o{ mascotas : "clasifica"
    mascotas ||--|| reportes : "se describe en"
    ubicaciones ||--o{ reportes : "ocurre en"
    reportes ||--o{ fotos : "tiene"
    reportes ||--o{ coincidencias : "perdida"
    reportes ||--o{ coincidencias : "encontrada"

    usuarios {
        int id_usuario PK
        varchar nombre
        varchar correo UK
        varchar telefono
        varchar password_hash
        datetime fecha_registro
    }

    tipos_animal {
        int id_tipo PK
        varchar nombre UK
    }

    ubicaciones {
        int id_ubicacion PK
        varchar provincia
        varchar canton
    }

    mascotas {
        int id_mascota PK
        int id_tipo FK
        varchar nombre
        varchar raza
        varchar color
        enum sexo
        enum tamano
        text caracteristicas
    }

    reportes {
        int id_reporte PK
        int id_usuario FK
        int id_mascota FK
        int id_ubicacion FK
        enum tipo_reporte "perdida o encontrada"
        date fecha_evento
        varchar direccion_detalle
        enum estado "activo, resuelto, cerrado"
        datetime fecha_publicacion
    }

    fotos {
        int id_foto PK
        int id_reporte FK
        varchar ruta_archivo
        datetime fecha_subida
    }

    coincidencias {
        int id_coincidencia PK
        int id_reporte_perdida FK
        int id_reporte_encontrada FK
        tinyint puntaje "0 a 100"
        enum estado "pendiente, confirmada, descartada"
        datetime fecha_deteccion
    }
```

## Relaciones

| Relación | Tipo | Significado |
|---|---|---|
| usuarios → reportes | 1 a muchos | Un usuario puede publicar varios reportes. |
| tipos_animal → mascotas | 1 a muchos | Cada mascota es de un tipo (perro, gato, etc.). |
| mascotas → reportes | 1 a 1 | Cada reporte describe a una mascota. |
| ubicaciones → reportes | 1 a muchos | Cada reporte indica dónde se perdió o encontró la mascota. |
| reportes → fotos | 1 a muchos | Un reporte puede tener varias fotografías. |
| reportes → coincidencias | 1 a muchos (dos veces) | Une un reporte de mascota perdida con uno de mascota encontrada. |

## Revisión de tablas y funcionalidades

| Funcionalidad | Tablas que la cubren |
|---|---|
| Registro de usuario e inicio de sesión (Integrante 2) | `usuarios` (correo único y contraseña guardada como hash) |
| Formulario de mascotas perdidas y encontradas (Integrante 3) | `reportes.tipo_reporte` + `mascotas` |
| Características, fotografías, fecha y ubicación (Integrante 3) | `mascotas`, `fotos`, `reportes.fecha_evento`, `ubicaciones` |
| Consultar y administrar los reportes propios (Integrante 3) | `reportes.id_usuario` y `reportes.estado` |
| Filtros por tipo de animal, color, sexo y ubicación (Integrante 4) | `tipos_animal`, `mascotas.color`, `mascotas.sexo`, `ubicaciones` |
| Resultados y posibles coincidencias (Integrante 4) | `coincidencias` (puntaje y estado de cada pareja perdida/encontrada) |

## Posibles coincidencias

Se compara una mascota perdida con una encontrada del mismo tipo de animal:

- Mismo color: 35 puntos
- Mismo sexo: 25 puntos (10 si uno de los dos es "Desconocido")
- Misma provincia: 25 puntos
- Fechas con 15 días o menos de diferencia: 15 puntos

Con 60 puntos o más se muestra como posible coincidencia.
