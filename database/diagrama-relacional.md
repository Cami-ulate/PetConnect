# Diagrama relacional de PetConnect

Tablas de PetConnect y sus relaciones. Script: [`petconnect.sql`](petconnect.sql).

```mermaid
erDiagram
    usuarios ||--o{ reportes : "publica"
    tipos_animal ||--o{ mascotas : "clasifica"
    mascotas ||--|| reportes : "se describe en"
    ubicaciones ||--o{ reportes : "ocurre en"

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
        varchar ruta_foto
        enum estado "activo, resuelto, cerrado"
        datetime fecha_publicacion
    }
```

## Relaciones

| Relación | Tipo | Significado |
|---|---|---|
| usuarios → reportes | 1 a muchos | Un usuario puede publicar varios reportes. |
| tipos_animal → mascotas | 1 a muchos | Cada mascota es de un tipo (perro, gato, etc.). |
| mascotas → reportes | 1 a 1 | Cada reporte describe a una mascota. |
| ubicaciones → reportes | 1 a muchos | Cada reporte indica dónde se perdió o encontró la mascota. |

## Revisión de tablas y funcionalidades

| Funcionalidad | Tablas que la cubren |
|---|---|
| Registro de usuario e inicio de sesión (Integrante 2) | `usuarios` |
| Formulario de mascotas perdidas y encontradas (Integrante 3) | `reportes.tipo_reporte` + `mascotas` |
| Características, fotografía, fecha y ubicación (Integrante 3) | `mascotas`, `reportes.ruta_foto`, `reportes.fecha_evento`, `ubicaciones` |
| Consultar y administrar los reportes propios (Integrante 3) | `reportes.id_usuario` y `reportes.estado` |
| Búsqueda con filtros por tipo, color, sexo, tamaño y ubicación (Integrante 4) | `tipos_animal`, `mascotas.color`, `mascotas.sexo`, `mascotas.tamano`, `ubicaciones` |

## Fotografía

Cada reporte tiene una sola foto. En `reportes.ruta_foto` se guarda la ruta
de la imagen (por ejemplo `assets/img/reportes/foto1.jpg`), no la imagen.

## Búsqueda

La búsqueda funciona solo con filtros. Por ejemplo: perro + negro + grande
muestra todos los reportes que cumplen esos filtros, y cada usuario compara
los resultados.