# 📦 Sistema de Inventario Simple

Un sistema básico de gestión de inventario desarrollado con **PHP puro**, **MySQL** y **Bootstrap 5**.

## 🎯 Objetivo Educativo

Este proyecto está diseñado como **material educativo** para aprender desarrollo web desde cero. Cada archivo incluye comentarios detallados explicando:

- ¿Qué hace cada línea de código?
- ¿Por qué se hace de esa manera?
- ¿Cómo funciona el flujo completo?
- Conceptos técnicos explicados paso a paso

## 📚 ¿Qué Aprenderás?

### Conceptos de Programación
- Variables y tipos de datos
- Condicionales (if/else)
- Bucles (while, foreach)
- Arrays asociativos
- Funciones de PHP

### Base de Datos
- Conexión a MySQL con mysqli
- Consultas SQL: SELECT, INSERT, UPDATE, DELETE
- Construcción de consultas dinámicas
- Manejo de resultados

### Desarrollo Web
- Formularios HTML
- Métodos GET y POST
- Sesiones PHP
- Redirecciones
- Bootstrap para diseño

### Patrón CRUD
- **C**reate: Crear productos
- **R**ead: Listar y ver productos
- **U**pdate: Editar productos
- **D**elete: Eliminar productos

## 🗂️ Estructura del Proyecto

```
inventario_simple/
├── PASO_A_PASO.md              ← Guía completa paso a paso (¡EMPIEZA AQUÍ!)
├── README.md                   ← Este archivo
│
├── config/
│   └── db.php                  ← Conexión a base de datos
│
├── productos/
│   ├── index.php               ← Listar productos (READ)
│   ├── crear.php               ← Crear producto (CREATE)
│   ├── ver.php                 ← Ver detalle (READ)
│   ├── editar.php              ← Editar producto (UPDATE)
│   └── eliminar.php            ← Eliminar producto (DELETE)
│
├── instalar_bd.php             ← Instalador de base de datos
├── login.php                   ← Inicio de sesión
├── logout.php                  ← Cerrar sesión
└── index.php                   ← Dashboard principal
```

## 🚀 Instalación Rápida

### Requisitos Previos
- **Servidor Web**: Apache
- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior
- Servidor local (XAMPP, WAMP, LAMP, etc.)

### Paso 1: Colocar Archivos
Copiar la carpeta `inventario_simple` en:
```
/var/www/html/proyectos/inventario_simple/
```

### Paso 2: Instalar Base de Datos
Abrir en el navegador:
```
http://localhost/proyectos/inventario_simple/instalar_bd.php
```

Esto creará:
- Base de datos: `inventario_simple`
- Tabla: `productos`
- 5 productos de ejemplo

### Paso 3: Iniciar Sesión
Abrir:
```
http://localhost/proyectos/inventario_simple/login.php
```

**Credenciales:**
- Usuario: `admin`
- Contraseña: `1234`

### ¡Listo! 🎉
Ya puedes empezar a usar el sistema.

## 📖 Cómo Estudiar Este Proyecto

### 1. Lee PASO_A_PASO.md
Archivo: `PASO_A_PASO.md`

Esta es la **guía principal** con explicaciones detalladas de:
- Estructura del proyecto
- Flujo de cada funcionalidad
- Conceptos técnicos
- Glosario de términos

### 2. Instala y Prueba
Sigue los pasos de instalación y prueba todas las funciones:
- Crear un producto
- Ver la lista
- Editar un producto
- Ver el detalle
- Eliminar un producto

### 3. Lee el Código Fuente
Cada archivo tiene **comentarios extensos** que explican:

```php
// Comentarios de una línea

/*
 * Comentarios de bloque
 * para explicaciones más largas
 */

/**
 * Comentarios de documentación
 * con secciones separadas
 */
```

### 4. Experimenta
Modifica el código y observa los cambios:
- Cambia los colores de Bootstrap
- Agrega nuevos campos a la tabla
- Modifica las validaciones
- Personaliza los mensajes

### 5. Orden de Lectura Sugerido

1. **instalar_bd.php** → Cómo se crea la base de datos
2. **config/db.php** → Conexión a MySQL
3. **login.php** → Autenticación con sesiones
4. **index.php** → Dashboard con estadísticas
5. **productos/index.php** → Listar con consultas
6. **productos/crear.php** → INSERT con formularios
7. **productos/ver.php** → Mostrar detalles
8. **productos/editar.php** → UPDATE pre-llenado
9. **productos/eliminar.php** → DELETE con confirmación
10. **logout.php** → Destruir sesiones

## 🔑 Conceptos Clave

### Sesiones PHP
```php
session_start();                    // Iniciar sesión
$_SESSION['usuario'] = 'admin';     // Guardar dato
if (isset($_SESSION['usuario'])) { } // Verificar sesión
session_destroy();                  // Cerrar sesión
```

### Consultas SQL
```php
// Listar todos
SELECT * FROM productos

// Buscar uno específico
SELECT * FROM productos WHERE id = 5

// Insertar nuevo
INSERT INTO productos (nombre, precio) VALUES ('Laptop', 2500)

// Actualizar existente
UPDATE productos SET precio = 3000 WHERE id = 5

// Eliminar
DELETE FROM productos WHERE id = 5
```

### Formularios
```php
// Verificar método
if ($_SERVER['REQUEST_METHOD'] == 'POST') { }

// Obtener datos
$nombre = $_POST['nombre'];  // De formulario POST
$id = $_GET['id'];          // De URL (?id=5)
```

### Redirecciones
```php
header('Location: index.php');
exit;
```

## 🎨 Tecnologías Utilizadas

| Tecnología | Versión | Propósito |
|-----------|---------|-----------|
| PHP | 7.4+ | Lógica del servidor |
| MySQL | 5.7+ | Base de datos |
| Bootstrap | 5.3.3 | Diseño responsive |
| mysqli | - | Conexión a MySQL |
| HTML5 | - | Estructura |
| JavaScript | - | Confirmaciones |

## 📊 Funcionalidades

### ✅ Implementadas
- [x] Autenticación con sesiones
- [x] Dashboard con estadísticas en tiempo real
- [x] CRUD completo de productos
- [x] Búsqueda por nombre
- [x] Filtro de stock bajo
- [x] Cálculo de valores totales
- [x] Formateo de precios y fechas
- [x] Alertas de stock
- [x] Confirmación de eliminación
- [x] Diseño responsive

### 🔮 Mejoras Futuras (Para Practicar)
- [ ] Usuarios en base de datos
- [ ] Categorías de productos
- [ ] Imágenes de productos
- [ ] Historial de movimientos
- [ ] Exportar a Excel/PDF
- [ ] Paginación de resultados
- [ ] Gráficas de inventario
- [ ] Código de barras
- [ ] Multi-idioma
- [ ] API REST

## 🐛 Solución de Problemas

### Error: "Access denied for user"
**Causa:** Credenciales incorrectas de MySQL

**Solución:** Editar `config/db.php`:
```php
$user = "tu_usuario";
$pass = "tu_contraseña";
```

### Error: "Table doesn't exist"
**Causa:** Base de datos no instalada

**Solución:** Ejecutar `instalar_bd.php`

### Página en blanco
**Causa:** Error de PHP sin mostrar

**Solución:** Activar errores en el primer archivo:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### No redirige después de login
**Causa:** Salida antes de `header()`

**Solución:** Verificar que no haya espacios antes de `<?php`

## 📝 Buenas Prácticas Aplicadas

- ✅ Comentarios extensos y explicativos
- ✅ Código indentado y legible
- ✅ Nombres de variables descriptivos
- ✅ Separación de lógica y presentación
- ✅ Validación de datos (básica)
- ✅ Manejo de errores
- ✅ Diseño responsive
- ✅ Confirmaciones de acciones críticas

## 🔒 Seguridad (Limitaciones)

⚠️ **IMPORTANTE:** Este es un proyecto educativo simplificado.

**No incluye:**
- Prepared statements (prevención de SQL Injection)
- Encriptación de contraseñas
- Validación exhaustiva de inputs
- Protección CSRF
- Sanitización de salidas (XSS)
- Rate limiting
- HTTPS

**Para producción, implementar:**
```php
// Prepared statements
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Hash de contraseñas
$hash = password_hash($password, PASSWORD_DEFAULT);
password_verify($password, $hash);

// Sanitización
$nombre = htmlspecialchars($_POST['nombre'], ENT_QUOTES, 'UTF-8');
```

## 🎓 Recursos de Aprendizaje

### Documentación Oficial
- [PHP Manual](https://www.php.net/manual/es/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap Docs](https://getbootstrap.com/docs/)

### Tutoriales Recomendados
- W3Schools PHP
- MDN Web Docs
- PHP: The Right Way

## 👨‍💻 Autor

Sistema educativo creado para enseñar fundamentos de desarrollo web.

## 📄 Licencia

Uso educativo libre. Modifica y aprende.

---

## 🎯 Próximos Pasos

1. **Instala el sistema** siguiendo los pasos de instalación
2. **Lee PASO_A_PASO.md** para entender la arquitectura
3. **Explora el código** con los comentarios como guía
4. **Experimenta** modificando el código
5. **Extiende** agregando nuevas funcionalidades

---

**¡Feliz Aprendizaje! 🚀📚**

Si tienes dudas, revisa los comentarios en cada archivo. ¡Todo está explicado!
