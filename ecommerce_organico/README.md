# Plataforma de Comercio Electrónico para Productos Orgánicos

Sistema web para la venta de productos orgánicos que conecta agricultores con clientes, implementando gestión de productos, carrito de compras, pedidos y valoraciones.

## Características Principales

### Gestión de Productos (RF-007, RF-008, RF-011)
- **Agricultores** pueden agregar productos con: nombre, descripción, precio, categoría, stock, unidad, imagen, certificación orgánica y ubicación
- Editar y desactivar productos existentes
- Ver detalles completos de cada producto con información del agricultor

### Catálogo Público (RF-009, RF-010)
- Filtros por: categoría, certificación orgánica, ubicación
- Búsqueda por nombre o descripción
- Vista de productos con imágenes y calificaciones

### Carrito de Compras (RF-012 a RF-016)
- Agregar productos al carrito con validación de stock
- Modificar cantidades de productos
- Eliminar productos del carrito
- Vaciar carrito completo
- Cálculo automático de totales

### Gestión de Pedidos (RF-017 a RF-021)
- Checkout con dirección de entrega y método de pago
- Generación de código único por pedido
- Actualización automática de stock
- Estados de pedidos: pendiente, procesando, enviado, entregado, cancelado
- Historial completo de pedidos del cliente

### Sistema de Valoraciones (RF-022 a RF-025)
- Calificar productos del 1 al 5 estrellas
- Calificar agricultores del 1 al 5 estrellas
- Comentarios opcionales
- Cálculo automático de promedios
- Visualización de valoraciones en productos y catálogo

### Reportes
- Exportación PDF y CSV para:
  - Productos
  - Pedidos
  - Valoraciones

## Estructura de Base de Datos

### Tablas Principales
- `usuarios`: clientes, agricultores y administradores
- `productos`: inventario con certificación orgánica
- `carrito`: items del carrito por usuario
- `pedidos`: órdenes de compra con estados
- `detalle_pedido`: productos por pedido
- `valoraciones`: calificaciones de productos y agricultores

## Instalación

1. Configurar base de datos en `config/db.php`
2. Ejecutar `instalar_bd.php` en el navegador
3. Usuarios predefinidos:
   - **Admin**: admin@admin.com / admin123
   - **Agricultor**: agricultor@test.com / agri123
   - **Cliente**: cliente@test.com / cli123

## Tecnologías

- **Backend**: PHP procedural con mysqli
- **Frontend**: Bootstrap 5.3.3
- **Base de Datos**: MySQL
- **PDF**: TCPDF library
- **Autenticación**: Sesiones PHP con MD5

## Módulos del Sistema

### `/productos`
- `index.php`: Listado de productos
- `crear.php`: Formulario de nuevo producto
- `editar.php`: Modificar producto existente
- `desactivar.php`: Desactivar producto
- `ver.php`: Detalle con valoraciones
- `pdf.php`, `csv.php`: Exportaciones

### `/carrito`
- `index.php`: Ver carrito
- `agregar.php`: Añadir producto
- `modificar.php`: Actualizar cantidad
- `eliminar.php`: Quitar producto
- `vaciar.php`: Limpiar carrito
- `checkout.php`: Finalizar compra
- `crear.php`: Procesar pedido

### `/pedidos`
- `index.php`: Historial de pedidos
- `ver.php`: Detalle de pedido
- `pdf.php`, `csv.php`: Exportaciones

### `/valoraciones`
- `crear.php`: Formulario de valoración
- `guardar.php`: Procesar valoración
- `index.php`: Listado de valoraciones
- `pdf.php`, `csv.php`: Exportaciones

## Flujo de Uso

1. **Agricultor** agrega productos con certificación
2. **Cliente** navega catálogo con filtros
3. Añade productos al carrito validando stock
4. Procede a checkout con dirección y pago
5. Sistema genera pedido con código único y actualiza stock
6. Cliente puede valorar productos y agricultor
7. Promedios se calculan automáticamente

## Seguridad

- Validación de sesiones en todas las páginas
- Control de acceso por tipo de usuario
- Validación de stock antes de agregar al carrito
- Sanitización básica de entradas

## Autor

Sistema desarrollado siguiendo principios de simplicidad y eficiencia.
