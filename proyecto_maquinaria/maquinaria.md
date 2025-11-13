# Sistema de Gestión de Maquinaria Agrícola - Resumen de Requerimientos y Especificaciones

---

## Requerimientos funcionales cumplidos

1. **CRUD de Maquinaria**
   - Alta, listado, edición, eliminación y detalles de maquinaria agrícola.
   - Campos manejados: tipo, marca, modelo, año, número de serie, horas de uso, estado.

2. **CRUD modular de Mantenimientos**
   - Registro, edición, eliminación y consulta de mantenimientos por cada máquina.
   - Campos: fecha, tipo de mantenimiento, costo, técnico, próxima revisión.

3. **CRUD modular de Consumos de Combustible**
   - Registro, edición, eliminación y consulta de consumos por máquina.
   - Campos: fecha, litros, precio, rendimiento, operador.

4. **Reportes PDF**
   - Mantenimientos pendientes (por revisar).
   - Costos operativos totales por maquinaria.

5. **Exportación de datos a CSV**
   - Descargar los listados de maquinaria, mantenimientos y combustible en formato Excel/CSV.

6. **Dashboard/Resumen**
   - Estadísticas clave: totales de maquinaria, mantenimientos, pendientes, consumos y litros.
   - Visualización rápida mediante tarjetas Bootstrap.

7. **Navegación centralizada**
   - Menú fijo con enlaces a los módulos CRUD y reportes.

8. **Autenticación básica (login/logout)**
   - Acceso a módulos protegido por sesión/login.
   - El usuario administrador se crea directamente desde consola y base de datos.

---

## Especificaciones técnicas y consideraciones

- **Tecnologías empleadas:**
  - Backend: PHP procedural sencillo (sin frameworks).
  - Frontend: Bootstrap 5.3 (CDN) para estética rápida.
  - Base de datos: MySQL.
  - PDF: Librería TCPDF local.
  - Exportaciones: Funciones nativas `fputcsv` de PHP.
  - Seguridad: Prepared statements en SQL.
  - Sesión: Uso nativo de PHP (`session_start()`).

- **Estructura de carpetas:**
  ```
  /proyecto_maquinaria/
    |-- maquinaria/        (CRUD maquinaria y exportar_csv.php)
    |-- mantenimientos/    (CRUD mantenimientos y exportar_csv.php)
    |-- combustible/       (CRUD combustible y exportar_csv.php)
    |-- reportes/          (Reportes PDF usando TCPDF)
    |-- config/            (db.php conexión única)
    |-- TCPDF/             (librería descargada localmente)
    |-- login.php
    |-- logout.php
    |-- index.php          (dashboard + menú)
  ```
- **Usuario Administrador:**
  - Se crea manualmente ejecutando un INSERT en MySQL, usando contraseña encriptada generada por `password_hash()` de PHP.
  - No registra usuarios por web (puede añadirse como mejora).

- **Protección y roles:**
  - Login obligatorio para el acceso.
  - Rol previsto (admin/usuario, ampliable), solo implementado para autenticación básica, no para restricciones por niveles/grupos aún.

- **Metodología**
  - **Simplicidad**:  
    El sistema emplea solo PHP procedural puro con dependencias mínimas y sin frameworks. El manejo de cada módulo es modular y directo, por carpetas, muy amigable para pruebas y aprendizaje.
  - **Seguridad**:  
    Uso de sentencias preparadas para prevenir inyecciones SQL, y validación de entradas mínima.
  - **Navegabilidad**:  
    Todo el acceso se gestiona por menú claro y rutas bien definidas.
  - **Portabilidad**:  
    No requiere Composer, solo dependencias descargadas directamente (ejemplo TCPDF).

- **Principales ventajas del método usado:**
  - Facilísima instalación/copia/migración, apto para entornos de laboratorio o PYMES.
  - Bastante seguro para pruebas, fácil de auditar.
  - Módulos independientes (mantenimientos, combustible… cada uno en su carpeta).
  - Menú siempre visible con enlaces claros.

- **Limitaciones (perfectamente aceptables para pruebas pero mejorables en futuro):**
  - Registro de usuarios solo desde consola/DB.
  - No hay filtros avanzados ni paginación en los listados.
  - No hay sistema de roles o permisos avanzados.
  - No hay recuperación de contraseña.
  - Poco JavaScript, sin AJAX.
  - Validaciones principalmente en el backend.

---

## Conclusión

El sistema implementado cumple completamente los requisitos funcionales mínimos para gestionar maquinaria agrícola, asociar mantenimientos y consumos de combustible, generar reportes PDF, exportar datos, mostrar resúmenes y proveer autenticación básica, todo en un entorno seguro, modular y extremadamente simple de entender y adaptar.

**Ideal para ambientes educativos, laboratorios, y como base para proyectos más avanzados.**
