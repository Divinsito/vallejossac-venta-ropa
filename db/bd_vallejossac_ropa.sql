-- ========================================
-- Base de datos bd_venta_ropa
-- ========================================
CREATE DATABASE IF NOT EXISTS bd_venta_ropa;
USE bd_venta_ropa;

-- 1. Categorias
CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    codigo_categoria CHAR(6) NOT NULL,
    nombre_categoria VARCHAR(50) NOT NULL,
    descripcion TEXT
);

-- 2. Proveedores
CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    codigo_proveedor CHAR(6) NOT NULL,
    nombre_proveedor VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(15),
    email VARCHAR(100),
    direccion TEXT
);

-- 3. Productos
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    codigo_producto CHAR(6) NOT NULL,
    nombre_producto VARCHAR(100) NOT NULL,
    descripcion TEXT,
    referencia VARCHAR(50),
    precio_costo DECIMAL(10,2) NOT NULL,
    precio_venta DECIMAL(10,2) NOT NULL,
    id_categoria INT,
    id_proveedor INT,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria),
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

-- 4. Tallas
CREATE TABLE IF NOT EXISTS tallas (
    id_talla INT AUTO_INCREMENT PRIMARY KEY,
    codigo_talla CHAR(6) NOT NULL,
    nombre_talla VARCHAR(10) NOT NULL
);

-- 5. Inventario
CREATE TABLE IF NOT EXISTS inventario (
    id_inventario INT AUTO_INCREMENT PRIMARY KEY,
    codigo_inventario CHAR(6) NOT NULL,
    id_producto INT NOT NULL,
    id_talla INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 0,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_talla) REFERENCES tallas(id_talla)
);

-- 6. Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    codigo_cliente CHAR(6) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100),
    dni VARCHAR(20),
    email VARCHAR(100),
    telefono VARCHAR(15),
    direccion TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 7. Pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    codigo_pedido CHAR(6) NOT NULL UNIQUE,
    codigo_cliente CHAR(6) NOT NULL,
    fecha_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('PENDIENTE','ENVIADO','ENTREGADO','CANCELADO') DEFAULT 'PENDIENTE',
    metodo_pago ENUM('EFECTIVO','TARJETA','TRANSFERENCIA') DEFAULT 'EFECTIVO',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (codigo_cliente) REFERENCES clientes(codigo_cliente)
);

-- 8. Detalle de Pedidos
CREATE TABLE IF NOT EXISTS detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    codigo_detalle CHAR(6) NOT NULL,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    id_talla INT,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_talla) REFERENCES tallas(id_talla)
);

-- Categorias
INSERT INTO categorias (codigo_categoria, nombre_categoria, descripcion) VALUES
('C00001', 'Camisetas', 'Camisetas de algodón y poliéster'),
('C00002', 'Pantalones', 'Pantalones largos y cortos'),
('C00003', 'Chaquetas', 'Chaquetas de invierno y verano'),
('C00004', 'Zapatos', 'Calzado deportivo y casual'),
('C00005', 'Accesorios', 'Sombreros, bufandas, cinturones'),
('C00006', 'Sudaderas', 'Sudaderas con y sin capucha'),
('C00007', 'Faldas', 'Faldas cortas y largas'),
('C00008', 'Trajes', 'Trajes formales y casuales'),
('C00009', 'Ropa interior', 'Calzoncillos, bragas, sujetadores'),
('C00010', 'Calcetines', 'Calcetines de distintos colores y materiales');

-- Proveedores
INSERT INTO proveedores (codigo_proveedor, nombre_proveedor, contacto, telefono, email, direccion) VALUES
('P00001', 'Textiles SA', 'Juan Perez', '987654321', 'juan@textiles.com', 'Av. Lima 123'),
('P00002', 'Moda Global', 'Ana Torres', '987654322', 'ana@modaglobal.com', 'Calle Comercio 45'),
('P00003', 'Calzado Plus', 'Luis Ramirez', '987654323', 'luis@calzado.com', 'Av. Central 78'),
('P00004', 'Accesorios SRL', 'Marta Lopez', '987654324', 'marta@accesorios.com', 'Calle Falsa 123'),
('P00005', 'Confecciones ABC', 'Carlos Díaz', '987654325', 'carlos@abc.com', 'Av. Sol 67'),
('P00006', 'Ropa Deportiva', 'Sofia Martinez', '987654326', 'sofia@deportiva.com', 'Calle Luna 89'),
('P00007', 'Elegancia SA', 'Fernando Soto', '987654327', 'fernando@elegancia.com', 'Av. Estrella 101'),
('P00008', 'Moda Kids', 'Valeria Ponce', '987654328', 'valeria@kids.com', 'Calle Niños 15'),
('P00009', 'Casual Wear', 'Diego Alvarez', '987654329', 'diego@casual.com', 'Av. Primavera 20'),
('P00010', 'Accesorios Plus', 'Laura Castillo', '987654330', 'laura@casual.com','Calle Verano 33');

-- Productos
INSERT INTO productos (codigo_producto, nombre_producto, descripcion, referencia, precio_costo, precio_venta, id_categoria, id_proveedor) VALUES
('PR0001', 'Camiseta Básica', 'Camiseta de algodón', 'REF001', 10.00, 20.00, 1, 1),
('PR0002', 'Pantalón Jeans', 'Jeans azul', 'REF002', 15.00, 35.00, 2, 2),
('PR0003', 'Chaqueta Invierno', 'Chaqueta acolchada', 'REF003', 30.00, 60.00, 3, 3),
('PR0004', 'Zapato Deportivo', 'Calzado running', 'REF004', 25.00, 50.00, 4, 3),
('PR0005', 'Sombrero Verano', 'Sombrero de paja', 'REF005', 5.00, 15.00, 5, 4),
('PR0006', 'Sudadera Capucha', 'Sudadera con capucha', 'REF006', 20.00, 40.00, 6, 6),
('PR0007', 'Falda Larga', 'Falda de tela ligera', 'REF007', 12.00, 25.00, 7, 2),
('PR0008', 'Traje Formal', 'Traje de oficina', 'REF008', 50.00, 100.00, 8, 7),
('PR0009', 'Ropa Interior', 'Pack 3 unidades', 'REF009', 8.00, 18.00, 9, 5),
('PR0010', 'Calcetines Deportivos', 'Calcetines algodón', 'REF010', 3.00, 8.00, 10, 8);

-- Tallas
INSERT INTO tallas (codigo_talla, nombre_talla) VALUES
('T0001', 'S'),('T0002', 'M'),('T0003', 'L'),('T0004', 'XL'),('T0005', 'XXL'),
('T0006', '30'),('T0007', '32'),('T0008', '34'),('T0009', '36'),('T0010', '38');

-- Inventario
INSERT INTO inventario (codigo_inventario, id_producto, id_talla, cantidad) VALUES
('I00001', 1, 1, 50),
('I00002', 1, 2, 40),
('I00003', 2, 3, 30),
('I00004', 2, 4, 20),
('I00005', 3, 1, 15),
('I00006', 3, 2, 25),
('I00007', 4, 3, 10),
('I00008', 4, 4, 12),
('I00009', 5, 5, 50),
('I00010', 6, 1, 35);

-- Clientes
INSERT INTO clientes (codigo_cliente, nombre, apellido, dni, email, telefono, direccion) VALUES
('CL0001', 'Juan', 'Perez', '12345678', 'juan@mail.com', '987654321', 'Av. Lima 123'),
('CL0002', 'Ana', 'Torres', '87654321', 'ana@mail.com', '987654322', 'Calle Comercio 45'),
('CL0003', 'Luis', 'Ramirez', '11223344', 'luis@mail.com', '987654323', 'Av. Central 78'),
('CL0004', 'Marta', 'Lopez', '44332211', 'marta@mail.com', '987654324', 'Calle Falsa 123'),
('CL0005', 'Carlos', 'Diaz', '55667788', 'carlos@mail.com', '987654325', 'Av. Sol 67'),
('CL0006', 'Sofia', 'Martinez', '99887766', 'sofia@mail.com', '987654326', 'Calle Luna 89'),
('CL0007', 'Fernando', 'Soto', '66778899', 'fernando@mail.com', '987654327', 'Av. Estrella 101'),
('CL0008', 'Valeria', 'Ponce', '22334455', 'valeria@mail.com', '987654328', 'Calle Niños 15'),
('CL0009', 'Diego', 'Alvarez', '33445566', 'diego@mail.com', '987654329', 'Av. Primavera 20'),
('CL0010', 'Laura', 'Castillo', '44556677', 'laura@mail.com', '987654330', 'Calle Verano 33');

-- Pedidos
INSERT INTO pedidos (codigo_pedido, codigo_cliente, estado, metodo_pago, total) VALUES
('PD0001', 'CL0001', 'PENDIENTE', 'EFECTIVO', 100.00),
('PD0002', 'CL0002', 'ENVIADO', 'TARJETA', 150.00),
('PD0003', 'CL0003', 'ENTREGADO', 'TRANSFERENCIA', 200.00),
('PD0004', 'CL0004', 'PENDIENTE', 'EFECTIVO', 80.00),
('PD0005', 'CL0005', 'CANCELADO', 'TARJETA', 120.00),
('PD0006', 'CL0006', 'ENVIADO', 'TRANSFERENCIA', 60.00),
('PD0007', 'CL0007', 'ENTREGADO', 'EFECTIVO', 180.00),
('PD0008', 'CL0008', 'PENDIENTE', 'TARJETA', 220.00),
('PD0009', 'CL0009', 'ENVIADO', 'TRANSFERENCIA', 90.00),
('PD0010', 'CL0010', 'ENTREGADO', 'EFECTIVO', 140.00);

-- Detalle de pedidos
INSERT INTO detalle_pedido (codigo_detalle, id_pedido, id_producto, id_talla, cantidad, precio_unitario, subtotal) VALUES
('DP0001', 1, 1, 1, 2, 20.00, 40.00),
('DP0002', 1, 2, 3, 1, 35.00, 35.00),
('DP0003', 2, 3, 2, 1, 60.00, 60.00),
('DP0004', 3, 4, 3, 2, 50.00, 100.00),
('DP0005', 4, 5, 5, 1, 15.00, 15.00),
('DP0006', 5, 6, 1, 3, 40.00, 120.00),
('DP0007', 6, 7, 2, 2, 25.00, 50.00),
('DP0008', 7, 8, 4, 1, 100.00, 100.00),
('DP0009', 8, 9, 1, 2, 18.00, 36.00),
('DP0010', 9, 10, 1, 5, 8.00, 40.00);

-- INVENTARIO
DROP PROCEDURE IF EXISTS sp_listar_inventario;
DELIMITER $$
CREATE PROCEDURE sp_listar_inventario()
BEGIN
    SELECT 
        i.id_inventario,
        i.codigo_inventario,
        p.nombre_producto AS producto,
        t.nombre_talla AS talla,
        i.cantidad
    FROM inventario i
    LEFT JOIN productos p ON i.id_producto = p.id_producto
    LEFT JOIN tallas t ON i.id_talla = t.id_talla
    ORDER BY i.id_inventario;
END $$
DELIMITER ;

-- Reporte stock bajo
DROP PROCEDURE IF EXISTS sp_reporte_stock_bajo;
DELIMITER $$
CREATE PROCEDURE sp_reporte_stock_bajo()
BEGIN
    SELECT 
        p.codigo_producto,
        p.nombre_producto, 
        t.codigo_talla,
        t.nombre_talla, 
        i.cantidad AS stock_actual
    FROM inventario i
    JOIN productos p ON i.id_producto = p.id_producto
    JOIN tallas t ON i.id_talla = t.id_talla
    ORDER BY i.cantidad ASC
    LIMIT 10;
END $$
DELIMITER ;

-- PRODUCTOS
DROP PROCEDURE IF EXISTS sp_listar_productos;
DELIMITER $$
CREATE PROCEDURE sp_listar_productos()
BEGIN
    SELECT 
        p.id_producto,
        p.codigo_producto,
        p.nombre_producto,
        p.descripcion,
        p.referencia,
        p.precio_costo,
        p.precio_venta,
        c.nombre_categoria AS categoria,
        pr.nombre_proveedor AS proveedor
    FROM productos p
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN proveedores pr ON p.id_proveedor = pr.id_proveedor;
END $$
DELIMITER ;

-- Reporte productos más vendidos
DROP PROCEDURE IF EXISTS sp_reporte_productos_mas_vendidos;
DELIMITER $$
CREATE PROCEDURE sp_reporte_productos_mas_vendidos(IN p_limite INT)
BEGIN
    SELECT 
        p.codigo_producto,
        p.nombre_producto, 
        SUM(dp.cantidad) AS total_unidades_vendidas
    FROM detalle_pedido dp
    JOIN productos p ON dp.id_producto = p.id_producto
    JOIN pedidos ped ON dp.id_pedido = ped.id_pedido
    WHERE ped.estado = 'ENTREGADO'
    GROUP BY p.id_producto, p.codigo_producto, p.nombre_producto
    ORDER BY total_unidades_vendidas DESC
    LIMIT p_limite;
END $$
DELIMITER ;

-- Reporte categorías más vendidas
DROP PROCEDURE IF EXISTS sp_reporte_categorias_mas_vendidas;
DELIMITER $$
CREATE PROCEDURE sp_reporte_categorias_mas_vendidas()
BEGIN
    SELECT 
        c.codigo_categoria,
        c.nombre_categoria,
        SUM(dp.subtotal) AS total_vendido
    FROM detalle_pedido dp
    JOIN productos p ON dp.id_producto = p.id_producto
    JOIN categorias c ON p.id_categoria = c.id_categoria
    JOIN pedidos ped ON dp.id_pedido = ped.id_pedido
    WHERE ped.estado = 'ENTREGADO'
    GROUP BY c.id_categoria, c.codigo_categoria, c.nombre_categoria
    ORDER BY total_vendido DESC
    LIMIT 10;
END $$
DELIMITER ;

-- Cliente
DROP PROCEDURE IF EXISTS sp_mostrar_cliente_por_codigo;
DELIMITER $$
CREATE PROCEDURE sp_mostrar_cliente_por_codigo(IN cod_cli CHAR(6))
BEGIN
    SELECT 
        id_cliente,
        codigo_cliente,
        nombre,
        apellido,
        dni,
        email,
        telefono,
        direccion,
        fecha_registro
    FROM clientes
    WHERE codigo_cliente = cod_cli;
END $$
DELIMITER ;

-- Registrar cliente
DROP PROCEDURE IF EXISTS sp_registrar_cliente;
DELIMITER $$
CREATE PROCEDURE sp_registrar_cliente(
    IN p_cod_cli CHAR(6),
    IN p_nombre VARCHAR(100),
    IN p_apellido VARCHAR(100),
    IN p_dni VARCHAR(20),
    IN p_email VARCHAR(100),
    IN p_telefono VARCHAR(15),
    IN p_direccion TEXT
)
BEGIN
    INSERT INTO clientes (
        codigo_cliente,
        nombre,
        apellido,
        dni,
        email,
        telefono,
        direccion,
        fecha_registro
    ) VALUES (
        p_cod_cli,
        p_nombre,
        p_apellido,
        p_dni,
        p_email,
        p_telefono,
        p_direccion,
        NOW()
    );
END $$
DELIMITER ;

-- Actualizar cliente
DROP PROCEDURE IF EXISTS sp_actualizar_cliente;
DELIMITER $$
CREATE PROCEDURE sp_actualizar_cliente(
    IN p_cod_cli VARCHAR(6),
    IN p_nombre VARCHAR(50),
    IN p_apellido VARCHAR(50),
    IN p_dni VARCHAR(20),
    IN p_email VARCHAR(100),
    IN p_telefono VARCHAR(15),
    IN p_direccion TEXT
)
BEGIN
    UPDATE clientes
    SET 
        nombre = p_nombre,
        apellido = p_apellido,
        dni = p_dni,
        email = p_email,
        telefono = p_telefono,
        direccion = p_direccion,
        fecha_registro = NOW()
    WHERE codigo_cliente = p_cod_cli;
END $$
DELIMITER ;

-- Borrar cliente
DROP PROCEDURE IF EXISTS sp_borrar_cliente;
DELIMITER $$
CREATE PROCEDURE sp_borrar_cliente(IN p_cod_cli CHAR(6))
BEGIN
    DELETE FROM clientes WHERE codigo_cliente = p_cod_cli;
END $$
DELIMITER ;

-- Filtrar cliente
DROP PROCEDURE IF EXISTS sp_filtrar_por_cliente;
DELIMITER $$
CREATE PROCEDURE sp_filtrar_por_cliente(IN valor VARCHAR(40))
BEGIN
    SELECT * FROM clientes
    WHERE codigo_cliente LIKE CONCAT('%', valor, '%')
       OR nombre LIKE CONCAT('%', valor, '%')
       OR apellido LIKE CONCAT('%', valor, '%')
       OR dni LIKE CONCAT('%', valor, '%')
       OR email LIKE CONCAT('%', valor, '%')
       OR telefono LIKE CONCAT('%', valor, '%')
       OR direccion LIKE CONCAT('%', valor, '%')
       OR DATE_FORMAT(fecha_registro, '%Y-%m-%d') LIKE CONCAT('%', valor, '%');
END $$
DELIMITER ;

-- Listar pedidos
DROP PROCEDURE IF EXISTS sp_listar_pedidos;
DELIMITER $$
CREATE PROCEDURE sp_listar_pedidos()
BEGIN
    SELECT 
        p.*,
        c.codigo_cliente,
        CONCAT(c.nombre, ' ', c.apellido) AS nombre_cliente
    FROM pedidos p
    INNER JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    ORDER BY p.fecha_pedido DESC;
END $$
DELIMITER ;

-- Mostrar pedido por código
DROP PROCEDURE IF EXISTS sp_mostrar_pedido_por_codigo;
DELIMITER $$
CREATE PROCEDURE sp_mostrar_pedido_por_codigo(IN cod_ped CHAR(6))
BEGIN
    SELECT 
        p.*,
        c.codigo_cliente,
        CONCAT(c.nombre, ' ', c.apellido) AS nombre_cliente
    FROM pedidos p
    INNER JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    WHERE p.codigo_pedido = cod_ped;
END $$
DELIMITER ;

-- Registrar pedido
DROP PROCEDURE IF EXISTS sp_registrar_pedido;
DELIMITER $$
CREATE PROCEDURE sp_registrar_pedido(
    IN cod_ped CHAR(6),
    IN cod_cli CHAR(6),
    IN fecha DATETIME,
    IN estado ENUM('PENDIENTE','ENVIADO','ENTREGADO','CANCELADO'),
    IN metodo ENUM('EFECTIVO','TARJETA','TRANSFERENCIA'),
    IN total DECIMAL(10,2)
)
BEGIN
    INSERT INTO pedidos(codigo_pedido, codigo_cliente, fecha_pedido, estado, metodo_pago, total)
    VALUES (cod_ped, cod_cli, fecha, estado, metodo, total);
END $$
DELIMITER ;

-- Actualizar pedido
DROP PROCEDURE IF EXISTS sp_actualizar_pedido;
DELIMITER $$
CREATE PROCEDURE sp_actualizar_pedido(
    IN cod_ped CHAR(6),
    IN cod_cli CHAR(6),
    IN fecha DATETIME,
    IN estado ENUM('PENDIENTE','ENVIADO','ENTREGADO','CANCELADO'),
    IN metodo ENUM('EFECTIVO','TARJETA','TRANSFERENCIA'),
    IN total DECIMAL(10,2)
)
BEGIN
    UPDATE pedidos
    SET codigo_cliente = cod_cli,
        fecha_pedido = fecha,
        estado = estado,
        metodo_pago = metodo,
        total = total
    WHERE codigo_pedido = cod_ped;
END $$
DELIMITER ;

-- Borrar pedido
DROP PROCEDURE IF EXISTS sp_borrar_pedido;
DELIMITER $$
CREATE PROCEDURE sp_borrar_pedido(IN cod_ped CHAR(6))
BEGIN
    DELETE FROM pedidos WHERE codigo_pedido = cod_ped;
END $$
DELIMITER ;

-- Filtrar pedidos
DROP PROCEDURE IF EXISTS sp_filtrar_pedido_por_codigo;
DELIMITER $$
CREATE PROCEDURE sp_filtrar_pedido_por_codigo(IN valor VARCHAR(100))
BEGIN
    SELECT 
        p.id_pedido,
        p.codigo_pedido,
        p.codigo_cliente,
        CONCAT(c.nombre, ' ', c.apellido) AS nombre_cliente,
        p.fecha_pedido,
        p.estado,
        p.metodo_pago,
        p.total
    FROM pedidos p
    INNER JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    WHERE valor IS NULL
          OR valor = ''
          OR p.id_pedido LIKE CONCAT('%', valor, '%')
          OR p.codigo_pedido LIKE CONCAT('%', valor, '%')
          OR p.codigo_cliente LIKE CONCAT('%', valor, '%')
          OR CONCAT(c.nombre, ' ', c.apellido) LIKE CONCAT('%', valor, '%')
          OR p.fecha_pedido LIKE CONCAT('%', valor, '%')
          OR p.estado LIKE CONCAT('%', valor, '%')
          OR p.metodo_pago LIKE CONCAT('%', valor, '%')
          OR p.total LIKE CONCAT('%', valor, '%')
    ORDER BY p.fecha_pedido DESC;
END $$
DELIMITER ;
DROP PROCEDURE IF EXISTS sp_listar_detalle_pedidos;
DELIMITER $$

CREATE PROCEDURE sp_listar_detalle_pedidos()
BEGIN
    SELECT 
        dp.codigo_detalle,
        p.codigo_pedido,
        pr.nombre_producto AS producto,
        t.nombre_talla AS talla,
        dp.cantidad,
        dp.precio_unitario,
        dp.subtotal
    FROM detalle_pedido dp
    INNER JOIN pedidos p ON dp.id_pedido = p.id_pedido
    INNER JOIN productos pr ON dp.id_producto = pr.id_producto
    LEFT JOIN tallas t ON dp.id_talla = t.id_talla;
END $$


DELIMITER ;



