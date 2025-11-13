CREATE DATABASE IF NOT EXISTS ecommerce_organico;
USE ecommerce_organico;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    tipo ENUM('cliente','agricultor','admin') DEFAULT 'cliente',
    direccion TEXT,
    telefono VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agricultor_id INT,
    nombre VARCHAR(200),
    descripcion TEXT,
    precio DECIMAL(10,2),
    categoria VARCHAR(100),
    stock INT DEFAULT 0,
    unidad VARCHAR(50),
    imagen VARCHAR(255),
    certificacion_organica BOOLEAN DEFAULT 0,
    activo BOOLEAN DEFAULT 1,
    ubicacion VARCHAR(200),
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agricultor_id) REFERENCES usuarios(id)
);

CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    producto_id INT,
    cantidad INT DEFAULT 1,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    cliente_id INT,
    direccion_entrega TEXT,
    metodo_pago VARCHAR(50),
    total DECIMAL(10,2),
    estado ENUM('pendiente','procesando','enviado','entregado','cancelado') DEFAULT 'pendiente',
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES usuarios(id)
);

CREATE TABLE detalle_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    producto_id INT,
    cantidad INT,
    precio_unitario DECIMAL(10,2),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

CREATE TABLE valoraciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    producto_id INT,
    agricultor_id INT,
    calificacion_producto INT CHECK(calificacion_producto BETWEEN 1 AND 5),
    calificacion_agricultor INT CHECK(calificacion_agricultor BETWEEN 1 AND 5),
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES usuarios(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (agricultor_id) REFERENCES usuarios(id)
);

INSERT INTO usuarios (nombre, email, password, tipo) VALUES 
('Admin', 'admin@organic.com', MD5('admin123'), 'admin'),
('Juan Agricultor', 'juan@farm.com', MD5('123'), 'agricultor'),
('María Cliente', 'maria@mail.com', MD5('123'), 'cliente');
