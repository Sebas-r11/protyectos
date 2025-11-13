# Sistema de Gestión de Fincas Ganaderas

Sistema web para administración integral de fincas ganaderas con gestión de animales, historial veterinario, control reproductivo y transacciones comerciales.

## Características Principales

### 1. Gestión de Animales (RF-001 a RF-005) ✓
- **Registrar animales** con: arete, especie, raza, sexo, fecha nacimiento, peso actual, foto
- **Editar** información de animales existentes
- **Desactivar/eliminar** animales (baja lógica)
- **Consultar** lista completa de animales activos
- **Búsqueda** por arete, especie o raza

### 2. Historial Veterinario (RF-006 a RF-008) ✓
- **Registrar** tratamientos/vacunas: tipo, producto, dosis, fecha, veterinario, observaciones
- **Consultar** historial médico completo por animal
- **Alertas** de vacunaciones pendientes (muestra vacunas que requieren refuerzo en próximos 30 días)

### 3. Control Reproductivo (RF-009 a RF-011) ✓
- **Registrar eventos**: celo, monta, inseminación, parto, aborto
- **Cálculo automático** de fecha esperada de parto (monta/inseminación + 283 días)
- **Alertas de partos próximos** con clasificación:
  - 🔴 URGENTE: 7 días o menos
  - 🟡 Próximo: 8-15 días
  - 🔵 Programado: 16-30 días

### 4. Ventas y Compras (RF-012 a RF-014) ✓
- **Registrar transacciones** de compra/venta de animales
- **Datos completos** de comprador/vendedor: nombre, documento, teléfono, dirección
- **Registrar** precio y método de pago

### 5. Consultas y Reportes (RF-018 a RF-020) ✓
- **Dashboard** con estadísticas en tiempo real:
  - Total animales activos
  - Nacimientos del mes
  - Partos próximos (30 días)
  - Tratamientos del día
- **Búsqueda avanzada** con filtros: especie, sexo, edad (min/max)
- **Exportación a Excel** de todos los módulos

## Estructura de Base de Datos

### Tablas
- `usuarios`: admin, ganaderos, veterinarios
- `animales`: inventario ganadero con fotos
- `historial_veterinario`: tratamientos y vacunas
- `eventos_reproductivos`: ciclo reproductivo completo
- `transacciones`: compras y ventas

## Instalación

1. Configurar base de datos en `config/db.php`
2. Ejecutar `instalar_bd.php` en el navegador
3. Usuarios predefinidos:
   - **Admin**: admin@finca.com / admin123
   - **Ganadero**: ganadero@finca.com / ganadero123
   - **Veterinario**: vet@finca.com / vet123

## Tecnologías

- **Backend**: PHP procedural con mysqli
- **Frontend**: Bootstrap 5.3.3
- **Base de Datos**: MySQL
- **Exportación**: Excel (.xls)
- **Autenticación**: Sesiones PHP con MD5

## Módulos del Sistema

### `/animales` - Gestión de Animales
- `index.php`: Lista con búsqueda por arete/especie/raza
- `crear.php`: Formulario de nuevo animal (7 campos)
- `editar.php`: Modificar animal existente
- `desactivar.php`: Baja lógica
- `ver.php`: Ficha completa con historial médico, reproductivo y transacciones
- `excel.php`: Exportación

### `/veterinario` - Historial Veterinario
- `index.php`: Lista con alertas de vacunas pendientes
- `crear.php`: Nuevo tratamiento/vacuna
- `editar.php`: Modificar registro
- `ver.php`: Detalle de tratamiento
- `excel.php`: Exportación

### `/reproductivo` - Control Reproductivo
- `index.php`: Lista con alertas de partos próximos (30, 15, 7 días)
- `crear.php`: Nuevo evento con cálculo automático de parto
- `editar.php`: Modificar evento
- `ver.php`: Detalle con días restantes para parto
- `excel.php`: Exportación

### `/transacciones` - Ventas y Compras
- `index.php`: Lista de transacciones con badges (compra/venta)
- `crear.php`: Nueva transacción con datos del tercero
- `editar.php`: Modificar transacción
- `ver.php`: Detalle completo con card colorizado
- `excel.php`: Exportación

### `/reportes` - Búsqueda Avanzada
- `busqueda.php`: Filtros múltiples (especie, sexo, edad min/max)
- `busqueda_excel.php`: Exportación de resultados filtrados

## Características Destacadas

### Automatización
- ✅ Cálculo automático de fecha de parto (283 días)
- ✅ Alertas inteligentes de vacunaciones próximas
- ✅ Sistema de alertas de partos con 3 niveles de urgencia
- ✅ Cálculo de edad en años y meses

### Interfaz
- 🎨 Dashboard con 4 cards estadísticos
- 🔍 Búsqueda en tiempo real
- 🏷️ Badges de colores para estados
- 📊 Tablas responsive con Bootstrap

### Reportes
- 📑 Exportación Excel en todos los módulos
- 🔎 Búsqueda avanzada con múltiples filtros
- 📈 Estadísticas en dashboard

## Flujo de Uso

1. **Ganadero** registra animales con todos sus datos
2. **Veterinario** registra tratamientos y vacunas
3. Sistema genera **alertas** de vacunaciones próximas
4. Se registran **eventos reproductivos** (monta/inseminación)
5. Sistema calcula **automáticamente** fecha de parto
6. Dashboard muestra **alertas** de partos próximos
7. Al vender/comprar animales se registra la **transacción**
8. **Búsqueda avanzada** permite análisis con filtros
9. Exportar datos a **Excel** para análisis externo

## Seguridad

- Validación de sesiones en todas las páginas
- Control de acceso por tipo de usuario
- Desactivación lógica (no se eliminan datos físicamente)
- Historial completo de todas las operaciones

## Autor

Sistema desarrollado con enfoque en simplicidad y eficiencia para fincas ganaderas.

**Total: 32 archivos | 5 módulos | 5 tablas MySQL**
