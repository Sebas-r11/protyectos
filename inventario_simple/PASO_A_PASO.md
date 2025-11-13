http://localhost/proyectos/inventario_simple/instalar_bd.php# 📦 Sistema de Inventario Simple - Guía Paso a Paso

## 📋 Descripción del Proyecto
Sistema básico para gestionar productos en un inventario con operaciones CRUD (Crear, Leer, Actualizar, Eliminar).

---

## 🗂️ Estructura del Proyecto

```
inventario_simple/
├── PASO_A_PASO.md          ← Esta guía
├── config/
│   └── db.php              ← Conexión a la base de datos
├── productos/
│   ├── index.php           ← Listar todos los productos
│   ├── crear.php           ← Formulario para crear producto
│   ├── editar.php          ← Formulario para editar producto
│   ├── eliminar.php        ← Eliminar producto
│   └── ver.php             ← Ver detalle de un producto
├── instalar_bd.php         ← Script para crear la base de datos
├── login.php               ← Página de inicio de sesión
├── logout.php              ← Cerrar sesión
└── index.php               ← Dashboard principal
```

---

## 🚀 PASO 1: Crear la Base de Datos

### Archivo: `instalar_bd.php`

**¿Qué hace?**
- Se conecta a MySQL
- Crea la base de datos `inventario_simple`
- Crea la tabla `productos` con 6 campos
- Inserta 5 productos de ejemplo

**Campos de la tabla productos:**
- `id`: Identificador único (auto-incremental)
- `nombre`: Nombre del producto (máx 100 caracteres)
- `descripcion`: Descripción detallada (texto largo)
- `cantidad`: Cantidad en stock (número entero)
- `precio`: Precio unitario (decimal con 2 decimales)
- `fecha_registro`: Fecha de creación automática

**Cómo usarlo:**
1. Abrir en el navegador: `http://localhost/proyectos/inventario_simple/instalar_bd.php`
2. Verás el mensaje: "Base de datos creada exitosamente"
3. Solo se ejecuta UNA vez

---

## 🔐 PASO 2: Sistema de Login

### Archivo: `login.php`

**¿Qué hace?**
- Muestra un formulario de inicio de sesión
- Valida usuario y contraseña (hardcoded, sin base de datos)
- Crea una sesión PHP para mantener al usuario autenticado
- Redirige al dashboard si las credenciales son correctas

**Credenciales válidas:**
- Usuario: `admin`
- Contraseña: `1234`

**Sesiones PHP:**
```php
session_start();  // Inicia la sesión
$_SESSION['usuario'] = 'admin';  // Guarda datos en la sesión
```

**Cómo funciona:**
1. Usuario ingresa credenciales
2. PHP compara con las credenciales hardcoded
3. Si coinciden, guarda el usuario en `$_SESSION['usuario']`
4. Redirige a `index.php`

---

## 🏠 PASO 3: Dashboard Principal

### Archivo: `index.php`

**¿Qué hace?**
- Verifica que el usuario esté autenticado (tiene sesión activa)
- Muestra estadísticas del inventario:
  - Total de productos
  - Valor total del inventario
  - Productos con stock bajo (< 10 unidades)
- Enlaces a la gestión de productos

**Protección de rutas:**
```php
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');  // Redirige si no está autenticado
    exit;
}
```

---

## 📦 PASO 4: CRUD de Productos

### 4.1 Listar Productos (`productos/index.php`)

**¿Qué hace?**
- Obtiene todos los productos de la base de datos
- Los muestra en una tabla HTML
- Cada fila tiene botones para: Ver, Editar, Eliminar

**Consulta SQL:**
```php
$result = $conn->query("SELECT * FROM productos ORDER BY id DESC");
```

**Bucle para mostrar:**
```php
while($row = $result->fetch_assoc()) {
    echo $row['nombre'];  // Muestra cada campo
}
```

---

### 4.2 Crear Producto (`productos/crear.php`)

**¿Qué hace?**
- Muestra un formulario HTML con 4 campos
- Al enviar (POST), inserta el producto en la base de datos
- Redirige a `index.php` después de guardar

**Flujo:**
1. Usuario llena el formulario
2. Hace clic en "Guardar"
3. PHP recibe los datos con `$_POST['nombre']`
4. Ejecuta INSERT INTO
5. Redirige con `header('Location: index.php')`

**Validación:**
- HTML5: `required` en los inputs
- PHP: Verifica que sea método POST

---

### 4.3 Ver Producto (`productos/ver.php`)

**¿Qué hace?**
- Recibe el ID del producto por URL: `ver.php?id=5`
- Consulta ese producto específico
- Muestra todos sus detalles en una tarjeta (card)

**Consulta específica:**
```php
$id = $_GET['id'];  // Obtiene el ID de la URL
$result = $conn->query("SELECT * FROM productos WHERE id=$id");
$producto = $result->fetch_assoc();  // Convierte a array
```

---

### 4.4 Editar Producto (`productos/editar.php`)

**¿Qué hace?**
- Recibe el ID por URL
- Carga los datos actuales del producto
- Muestra un formulario pre-llenado
- Al enviar, actualiza el producto

**Dos modos:**
1. **GET** (primera carga): Muestra el formulario con datos actuales
2. **POST** (al guardar): Ejecuta UPDATE y redirige

**Actualización:**
```php
UPDATE productos SET 
    nombre='$nombre', 
    descripcion='$desc', 
    cantidad=$cant, 
    precio=$precio 
WHERE id=$id
```

---

### 4.5 Eliminar Producto (`productos/eliminar.php`)

**¿Qué hace?**
- Recibe el ID por URL
- Elimina el producto de la base de datos
- Redirige inmediatamente a `index.php`

**Consulta:**
```php
DELETE FROM productos WHERE id=$id
```

**Seguridad básica:**
- Solo accesible si estás autenticado
- Sin confirmación (en producción se recomienda agregar)

---

## 🔌 PASO 5: Conexión a Base de Datos

### Archivo: `config/db.php`

**¿Qué hace?**
- Establece conexión con MySQL usando `mysqli`
- Se incluye en todos los archivos que necesitan acceso a BD

**Parámetros de conexión:**
```php
$host = "localhost";        // Servidor MySQL
$user = "appuser";          // Usuario de MySQL
$pass = "AsseRe11.";        // Contraseña
$db = "inventario_simple";  // Nombre de la base de datos
```

**Uso:**
```php
require_once("../config/db.php");  // Importa la conexión
// Ahora puedes usar $conn para hacer consultas
```

---

## 🎨 PASO 6: Estilos (Bootstrap)

**Framework CSS usado:** Bootstrap 5.3.3 (desde CDN)

**¿Qué es Bootstrap?**
- Framework CSS que proporciona componentes pre-diseñados
- No necesitas escribir CSS personalizado
- Responsive (se adapta a móviles)

**Componentes usados:**
- `container`: Contenedor centrado con márgenes
- `card`: Tarjetas con borde y sombra
- `table table-striped`: Tablas con filas alternadas
- `btn btn-primary`: Botones con colores predefinidos
- `form-control`: Inputs con estilo consistente

**Incluir Bootstrap:**
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
```

---

## 🔄 FLUJO COMPLETO DEL SISTEMA

### Caso de uso: Agregar un producto nuevo

1. **Usuario abre el navegador**
   - URL: `http://localhost/proyectos/inventario_simple/`

2. **Sistema detecta que no hay sesión**
   - Redirige a `login.php`

3. **Usuario ingresa credenciales**
   - Usuario: `admin`
   - Contraseña: `1234`
   - Click en "Iniciar Sesión"

4. **PHP valida credenciales**
   - Crea sesión: `$_SESSION['usuario'] = 'admin'`
   - Redirige a `index.php`

5. **Dashboard muestra estadísticas**
   - Usuario ve total de productos, valor, etc.
   - Click en "Gestión de Productos"

6. **Lista de productos**
   - `productos/index.php` muestra tabla
   - Click en "Nuevo Producto"

7. **Formulario de creación**
   - `productos/crear.php` muestra formulario vacío
   - Usuario llena:
     - Nombre: "Laptop Dell"
     - Descripción: "Laptop para oficina"
     - Cantidad: 15
     - Precio: 2500000
   - Click en "Guardar"

8. **PHP procesa el formulario**
   ```php
   INSERT INTO productos (nombre, descripcion, cantidad, precio) 
   VALUES ('Laptop Dell', 'Laptop para oficina', 15, 2500000)
   ```

9. **Redirige a lista**
   - `productos/index.php` ahora muestra 6 productos (5 originales + 1 nuevo)

---

## 🛠️ CONCEPTOS TÉCNICOS EXPLICADOS

### ¿Qué es CRUD?

**C**reate (Crear) → `crear.php`
**R**ead (Leer) → `index.php` y `ver.php`
**U**pdate (Actualizar) → `editar.php`
**D**elete (Eliminar) → `eliminar.php`

### ¿Qué es una Sesión PHP?

- Mecanismo para mantener datos entre páginas
- Se crea con `session_start()`
- Los datos se guardan en `$_SESSION[]`
- Persiste hasta que cierres el navegador o hagas logout

### ¿Qué es mysqli?

- Extensión de PHP para conectarse a MySQL
- `new mysqli(host, user, pass, db)` → crea conexión
- `$conn->query("SQL")` → ejecuta consulta
- `$result->fetch_assoc()` → obtiene fila como array asociativo

### ¿Qué son GET y POST?

**GET:**
- Envía datos en la URL: `editar.php?id=5`
- Se obtiene con `$_GET['id']`
- Visible para el usuario
- Ideal para: ver, editar, eliminar (cuando necesitas identificar un registro)

**POST:**
- Envía datos en el cuerpo de la petición HTTP
- No visible en la URL
- Se obtiene con `$_POST['nombre']`
- Ideal para: formularios, crear, actualizar

### ¿Qué es header('Location: ...')?

- Redirige a otra página
- Debe ejecutarse ANTES de cualquier salida HTML
- Se usa con `exit` para detener la ejecución

---

## 📝 ORDEN DE INSTALACIÓN

### Paso 1: Instalar la base de datos
```
http://localhost/proyectos/inventario_simple/instalar_bd.php
```

### Paso 2: Hacer login
```
http://localhost/proyectos/inventario_simple/login.php
Usuario: admin
Contraseña: 1234
```

### Paso 3: Ver dashboard
```
http://localhost/proyectos/inventario_simple/index.php
```

### Paso 4: Gestionar productos
```
http://localhost/proyectos/inventario_simple/productos/index.php
```

---

## 🐛 SOLUCIÓN DE PROBLEMAS

### Error: "Access denied for user"
**Solución:** Verificar usuario y contraseña en `config/db.php`

### Error: "Table doesn't exist"
**Solución:** Ejecutar `instalar_bd.php` primero

### Error: "Headers already sent"
**Solución:** No debe haber espacios o HTML antes de `<?php` en archivos con `header()`

### Página en blanco
**Solución:** Activar errores de PHP:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### No redirige después de login
**Solución:** Verificar que `session_start()` esté al inicio de TODOS los archivos

---

## ✅ CHECKLIST DE VERIFICACIÓN

- [ ] Base de datos creada (`instalar_bd.php` ejecutado)
- [ ] Puedo hacer login con admin/1234
- [ ] Dashboard muestra estadísticas correctas
- [ ] Puedo ver la lista de 5 productos iniciales
- [ ] Puedo crear un nuevo producto
- [ ] Puedo ver el detalle de un producto
- [ ] Puedo editar un producto existente
- [ ] Puedo eliminar un producto
- [ ] Al cerrar sesión, no puedo acceder sin login

---

## 🎓 PRÓXIMOS PASOS (Opcional)

1. **Agregar búsqueda:** Filtrar productos por nombre
2. **Paginación:** Mostrar 10 productos por página
3. **Validación:** Verificar que cantidad y precio sean números positivos
4. **Imágenes:** Permitir subir foto del producto
5. **Categorías:** Crear tabla categorías y relacionar
6. **Reportes:** Exportar inventario a Excel/PDF
7. **Alertas:** Notificar cuando stock sea bajo
8. **Historial:** Registrar movimientos de entrada/salida

---

## 📚 GLOSARIO

- **CRUD:** Create, Read, Update, Delete (operaciones básicas)
- **mysqli:** Extensión de PHP para MySQL
- **Session:** Datos que persisten entre páginas
- **Bootstrap:** Framework CSS para interfaces
- **CDN:** Red de distribución de contenido (archivos externos)
- **Primary Key:** Clave única de identificación (id)
- **Auto Increment:** Campo que se incrementa automáticamente
- **SQL:** Structured Query Language (lenguaje de consultas)
- **Header:** Función para redirigir en PHP
- **POST/GET:** Métodos HTTP para enviar datos

---

**¡Listo para empezar! 🚀**

Sigue cada paso en orden y consulta esta guía cuando tengas dudas.
