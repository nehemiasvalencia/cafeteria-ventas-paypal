/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - cafeteria
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;



/* esta insercion es para que se pueda hacer al modo administrador y ya los demas usuarios se pueden registrar por la pagina del sitio
INSERT INTO usuario (
    nombre,
    apellido,
    email,
    contra,
    telefono,
    rol
) VALUES (
    'Juan',
    'Pérez',
    'R3pMT0lGQyt5WnYzUG9FYnRFdldMNW1XekIrNll2cG55aDNjMTkxUkZ4QT0=',
    'OTBSMm9pTmdRazlkeEpGQXpBRDl5UT09',
    'RHBxYVlXaWExRjh4eGo5ZFo5dkRQUT09',
    'Admin'
);*/

CREATE DATABASE /*!32312 IF NOT EXISTS*/`cafeteria` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `cafeteria`;

/*Table structure for table `carrito` */

DROP TABLE IF EXISTS `carrito`;

CREATE TABLE `carrito` (
  `id_carrito` int(11) NOT NULL AUTO_INCREMENT,
  `id_producto` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1,
  `precio` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_carrito`),
  KEY `id_usuario` (`id_usuario`),
  KEY `fk_producto` (`id_producto`),
  CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`),
  CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`ID_Producto`),
  CONSTRAINT `fk_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`ID_Producto`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `carrito` */

/*Table structure for table `categorias` */

DROP TABLE IF EXISTS `categorias`;

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `categorias` */

/*Table structure for table `detalles_venta` */

DROP TABLE IF EXISTS `detalles_venta`;

CREATE TABLE `detalles_venta` (
  `id_detalle` int(11) NOT NULL AUTO_INCREMENT,
  `id_venta` int(11) DEFAULT NULL,
  `producto` varchar(100) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_venta` (`id_venta`),
  CONSTRAINT `detalles_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `detalles_venta` */

/*Table structure for table `productos` */

DROP TABLE IF EXISTS `productos`;

CREATE TABLE `productos` (
  `ID_Producto` int(11) NOT NULL AUTO_INCREMENT,
  `ID_Categoria` int(11) NOT NULL,
  `ID_Usuario` int(11) NOT NULL,
  `Nombre_Producto` varchar(100) NOT NULL,
  `Descripción` text DEFAULT NULL,
  `Precio` decimal(10,2) NOT NULL,
  `Imagen_URL` text DEFAULT NULL,
  `Tamaño` varchar(50) DEFAULT NULL,
  `Stock` int(11) DEFAULT 0,
  `Promoción` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`ID_Producto`),
  KEY `ID_Categoria` (`ID_Categoria`),
  KEY `ID_Usuario` (`ID_Usuario`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`ID_Categoria`) REFERENCES `categorias` (`id_categoria`),
  CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`ID_Usuario`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `productos` */

/*Table structure for table `usuario` */

DROP TABLE IF EXISTS `usuario`;

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` longtext NOT NULL,
  `contra` longtext NOT NULL,
  `telefono` longtext NOT NULL,
  `rol` varchar(50) DEFAULT NULL,
  `Estado` varchar(5) NOT NULL DEFAULT 'A' COMMENT 'I= Inactivo, A = Activo',
  `img` longtext DEFAULT 'img/Usuario/default.png' COMMENT 'Si no ha puesto una imagen el va a usar la por defecto',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `usuario` */

/*Table structure for table `ventas` */

DROP TABLE IF EXISTS `ventas`;

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT curdate(),
  `id_usuario` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `metodo_pago` varchar(20) DEFAULT NULL,
  `dirreccion` longtext DEFAULT NULL,
  PRIMARY KEY (`id_venta`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `ventas` */

/* Procedure structure for procedure `actualizarcarrito` */

/*!50003 DROP PROCEDURE IF EXISTS  `actualizarcarrito` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `actualizarcarrito`(
    in id int,
    in cantidad int,
    in precio_unitario decimal(10,2)
    )
BEGIN
	
	update carrito set `cantidad` = cantidad, `precio`= precio_unitario where `id_carrito` = id;

	END */$$
DELIMITER ;

/* Procedure structure for procedure `ActualizarUsuario` */

/*!50003 DROP PROCEDURE IF EXISTS  `ActualizarUsuario` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `ActualizarUsuario`(
    IN p_id INT,
    IN p_nombre VARCHAR(100),
    IN p_apellido VARCHAR(100),
    IN p_contra VARCHAR(1000),
    IN p_telefono VARCHAR(1000),
    IN p_email VARCHAR(1000),
    IN p_img VARCHAR(1000)
)
BEGIN
    UPDATE usuario
    SET 
        nombre = p_nombre,
        apellido = p_apellido,
        contra = p_contra,
        telefono = p_telefono,
        email = p_email,
        img = p_img
    WHERE id = p_id;
END */$$
DELIMITER ;

/* Procedure structure for procedure `actucategoria` */

/*!50003 DROP PROCEDURE IF EXISTS  `actucategoria` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `actucategoria`(
    IN p_id INT,
    IN p_nombre VARCHAR(100),
    IN p_descripcion VARCHAR(100)
    )
BEGIN
UPDATE categorias
SET nombre_categoria = p_nombre,
    descripcion = p_descripcion
WHERE id_categoria = p_id;
	END */$$
DELIMITER ;

/* Procedure structure for procedure `ActuProducto` */

/*!50003 DROP PROCEDURE IF EXISTS  `ActuProducto` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `ActuProducto`(
    IN p_ID_Producto INT,
    IN p_ID_Categoria INT, 
    IN p_ID_Usuario INT, 
    IN p_Nombre_Producto VARCHAR(255), 
    IN p_Descripcion TEXT, 
    IN p_Precio DECIMAL(10, 2), 
    IN p_Imagen_URL Text, 
    IN p_Tamano VARCHAR(100), 
    IN p_Stock INT,
    IN p_Promocion decimal(10,2)
)
BEGIN
    UPDATE Productos 
    SET 
        ID_Categoria = p_ID_Categoria,
        ID_Usuario = p_ID_Usuario,
        Nombre_Producto = p_Nombre_Producto,
        Descripción = p_Descripcion,
        Precio = p_Precio,
        Imagen_URL = p_Imagen_URL,
        Tamaño = p_Tamano,
        Stock = p_Stock,        `Promoción` = p_Promocion
    WHERE ID_Producto = p_ID_Producto;
END */$$
DELIMITER ;

/* Procedure structure for procedure `consultaIdCategoria` */

/*!50003 DROP PROCEDURE IF EXISTS  `consultaIdCategoria` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `consultaIdCategoria`(
    IN p_id INT)
BEGIN
	    SELECT * FROM categorias WHERE id_categoria = p_id;


	END */$$
DELIMITER ;

/* Procedure structure for procedure `consultar_d_v` */

/*!50003 DROP PROCEDURE IF EXISTS  `consultar_d_v` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `consultar_d_v`(
    in p_id_venta int)
BEGIN
	
	SELECT * FROM detalles_venta WHERE `id_venta` = p_id_venta;
	END */$$
DELIMITER ;

/* Procedure structure for procedure `consulta_id_venta` */

/*!50003 DROP PROCEDURE IF EXISTS  `consulta_id_venta` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `consulta_id_venta`(
    in p_id_venta int)
BEGIN
	
	SELECT * FROM ventas WHERE `id_venta` = p_id_venta;

	END */$$
DELIMITER ;

/* Procedure structure for procedure `consulta_V` */

/*!50003 DROP PROCEDURE IF EXISTS  `consulta_V` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `consulta_V`(
    in p_Usuario int)
BEGIN
	
	SELECT `id_venta`,`fecha`,`id_usuario`,`total`,`metodo_pago`,`dirreccion` FROM ventas WHERE `id_usuario` = p_Usuario;

	END */$$
DELIMITER ;

/* Procedure structure for procedure `deletecarrito` */

/*!50003 DROP PROCEDURE IF EXISTS  `deletecarrito` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `deletecarrito`(
    in id int)
BEGIN
	DELETE  FROM carrito WHERE `id_carrito`= id;
	END */$$
DELIMITER ;

/* Procedure structure for procedure `deleteCategoria` */

/*!50003 DROP PROCEDURE IF EXISTS  `deleteCategoria` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `deleteCategoria`(
    IN p_id INT
)
BEGIN
    -- Elimina la categoría con el id especificado
    DELETE FROM categorias WHERE id_categoria = p_id;
END */$$
DELIMITER ;

/* Procedure structure for procedure `deleteProducto` */

/*!50003 DROP PROCEDURE IF EXISTS  `deleteProducto` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `deleteProducto`(
    IN p_ID_Producto INT
)
BEGIN
    -- Eliminar los registros relacionados en otras tablas
    DELETE FROM carrito WHERE `id_producto` = p_ID_Producto;
    
    -- Eliminar el producto basado en el ID_Producto
    DELETE FROM Productos
    WHERE ID_Producto = p_ID_Producto;

END */$$
DELIMITER ;

/* Procedure structure for procedure `fechaventas` */

/*!50003 DROP PROCEDURE IF EXISTS  `fechaventas` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `fechaventas`(
    in p_fecha date)
BEGIN
	
	SELECT COUNT(*) AS fecha FROM ventas WHERE fecha= P_fecha;

	END */$$
DELIMITER ;

/* Procedure structure for procedure `fechaventas_v` */

/*!50003 DROP PROCEDURE IF EXISTS  `fechaventas_v` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `fechaventas_v`(   IN p_fecha DATE)
BEGIN
	SELECT `ventas`.`id_venta` AS `id_venta`,
  `ventas`.`fecha` AS `fecha`,
  `usuario`.`email` AS `email`,
  `ventas`.`total` AS `total`,
  `ventas`.`metodo_pago` AS `metodo_pago`,
  `ventas`.`dirreccion` AS `dirreccion`
FROM `ventas`
INNER JOIN `usuario` ON `usuario`.`id` = `ventas`.`id_usuario`  WHERE fecha= P_fecha;

	END */$$
DELIMITER ;

/* Procedure structure for procedure `findproductoId` */

/*!50003 DROP PROCEDURE IF EXISTS  `findproductoId` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `findproductoId`(
    IN p_id INT
    )
BEGIN

SELECT
  `p`.`ID_Producto`      AS `ID_Producto`,
  `p`.`Nombre_Producto`  AS `Nombre_Producto`,
  `c`.`nombre_categoria` AS `nombre_categoria`,
  `u`.`nombre`           AS `nombre`,
  `p`.`Descripción`     AS `Descripción`,
  `p`.`Precio`           AS `Precio`,
  `p`.`Imagen_URL`       AS `Imagen_URL`,
  `p`.`Tamaño`          AS `Tamaño`,
  `p`.`Stock`            AS `Stock`,
  `p`.`Promoción`       AS `Promoción`
FROM `productos` `p`
    JOIN `categorias` `c`
      ON `p`.`ID_Categoria` = `c`.`id_categoria`
   JOIN `usuario` `u`
     ON `p`.`ID_Usuario` = `u`.`id` WHERE ID_Producto = p_id;


	END */$$
DELIMITER ;

/* Procedure structure for procedure `findproductosnombre` */

/*!50003 DROP PROCEDURE IF EXISTS  `findproductosnombre` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `findproductosnombre`(
    IN p_nombre VARCHAR(500)
)
BEGIN
    SELECT * FROM productos WHERE Nombre_Producto = p_nombre;
END */$$
DELIMITER ;

/* Procedure structure for procedure `findproductousuario` */

/*!50003 DROP PROCEDURE IF EXISTS  `findproductousuario` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `findproductousuario`(
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        p.`ID_Producto`,
        c.`cantidad`,
        c.`ID_Usuario`,
        p.`Nombre_Producto`,
        p.`Descripción`,
        p.`Precio`,
        p.`Imagen_URL`,
        p.`Tamaño`,
        p.`Promoción`,c.`id_carrito`
    FROM 
        carrito c
    JOIN 
        productos p ON c.id_producto = p.id_producto
    WHERE 
        c.id_usuario = p_id_usuario;
END */$$
DELIMITER ;

/* Procedure structure for procedure `findUsuariosEmail` */

/*!50003 DROP PROCEDURE IF EXISTS  `findUsuariosEmail` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `findUsuariosEmail`(
        IN p_email VARCHAR(100)
)
BEGIN
SELECT * 
    FROM usuario 
    WHERE email = p_email ;
	END */$$
DELIMITER ;

/* Procedure structure for procedure `insercategorias` */

/*!50003 DROP PROCEDURE IF EXISTS  `insercategorias` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `insercategorias`(
    IN p_nombre VARCHAR(100),
    IN p_descripcion VARCHAR(100)
)
BEGIN

    INSERT INTO categorias (nombre_categoria, descripcion)
    VALUES (p_nombre, p_descripcion);

END */$$
DELIMITER ;

/* Procedure structure for procedure `InsertCarrito` */

/*!50003 DROP PROCEDURE IF EXISTS  `InsertCarrito` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertCarrito`(
    IN p_id_producto INT,
    IN p_id_usuario INT,
    in p_precio decimal(10,2)
)
BEGIN
    INSERT INTO carrito (id_producto, id_usuario,`precio`) 
    VALUES (p_id_producto, p_id_usuario,p_precio);
END */$$
DELIMITER ;

/* Procedure structure for procedure `insertProducto` */

/*!50003 DROP PROCEDURE IF EXISTS  `insertProducto` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `insertProducto`(
IN p_ID_Categoria INT,
    IN p_ID_Usuario INT,
    IN p_Nombre_Producto VARCHAR(100),
    IN p_Descripcion TEXT,
    IN p_Precio DECIMAL(10, 2),
    IN p_Imagen_URL Text,
    IN p_Tamano VARCHAR(50),
    IN p_Stock INT  
    )
BEGIN

INSERT INTO Productos (
        ID_Categoria, 
        ID_Usuario, 
        Nombre_Producto, 
        Descripción, 
        Precio, 
        Imagen_URL, 
        Tamaño, 
        Stock
    ) 
    VALUES (
        p_ID_Categoria, 
        p_ID_Usuario, 
        p_Nombre_Producto, 
        p_Descripcion, 
        p_Precio, 
        p_Imagen_URL, 
        p_Tamano, 
        p_Stock
    );
    
	END */$$
DELIMITER ;

/* Procedure structure for procedure `insertventas` */

/*!50003 DROP PROCEDURE IF EXISTS  `insertventas` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `insertventas`(
    IN p_id_usuario INT,
    IN p_Total DECIMAL(10, 2),
    IN p_metodo_pago VARCHAR(20),
    IN p_direccion LONGTEXT
)
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE c_cantidad INT;
    DECLARE c_precio DECIMAL(10, 2);
    DECLARE c_nombre_producto VARCHAR(500);

    -- Declarar cursor para seleccionar los productos del carrito
    DECLARE cur CURSOR FOR 
        SELECT carrito.cantidad, carrito.precio, productos.Nombre_Producto
        FROM carrito
        JOIN productos ON carrito.id_producto = productos.id_producto
        WHERE carrito.id_usuario = p_id_usuario;

    -- Manejador para cuando no haya más registros en el cursor
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    -- Insertar en la tabla ventas
    INSERT INTO ventas(id_usuario, total, metodo_pago, dirreccion) 
    VALUES (p_id_usuario, p_Total, p_metodo_pago, p_direccion);

    -- Obtener el último id de la venta insertada
    SET @id_venta = LAST_INSERT_ID();

    -- Abrir el cursor para recorrer los productos en el carrito
    OPEN cur;

    read_loop: LOOP
        FETCH cur INTO c_cantidad, c_precio, c_nombre_producto;
        IF done THEN
            LEAVE read_loop;
        END IF;

        -- Insertar en la tabla detalles_venta con los datos del producto
        INSERT INTO detalles_venta(id_venta, `producto`, cantidad, `precio_unitario`)
        VALUES (@id_venta, c_nombre_producto, c_cantidad, c_precio);
    END LOOP;

    -- Cerrar el cursor
    CLOSE cur;

    -- Eliminar los productos del carrito del usuario
    DELETE FROM carrito WHERE id_usuario = p_id_usuario;

END */$$
DELIMITER ;

/* Procedure structure for procedure `inserusuario` */

/*!50003 DROP PROCEDURE IF EXISTS  `inserusuario` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `inserusuario`(
    IN p_nombre VARCHAR(100),
    IN p_apellido VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_contra VARCHAR(100),
    IN p_telefono VARCHAR(100))
BEGIN

INSERT INTO usuario (nombre, apellido, email, contra, telefono)
VALUES (p_nombre, p_apellido, p_email, p_contra, p_telefono);

	END */$$
DELIMITER ;

/* Procedure structure for procedure `login` */

/*!50003 DROP PROCEDURE IF EXISTS  `login` */;

DELIMITER $$

/*!50003 CREATE DEFINER=`root`@`localhost` PROCEDURE `login`(
    IN p_email VARCHAR(100),
    IN p_contra VARCHAR(100)
)
BEGIN
    -- Busca al usuario con el email y contraseña proporcionados
    SELECT * 
    FROM usuario 
    WHERE email = p_email AND contra = p_contra;

    -- Puedes agregar más lógica, como verificar si el usuario existe o si la contraseña es correcta
END */$$
DELIMITER ;

/*Table structure for table `anioventas` */

DROP TABLE IF EXISTS `anioventas`;

/*!50001 DROP VIEW IF EXISTS `anioventas` */;
/*!50001 DROP TABLE IF EXISTS `anioventas` */;

/*!50001 CREATE TABLE  `anioventas`(
 `año` int(4) ,
 `total_anio` bigint(21) 
)*/;

/*Table structure for table `anio_ventas_v` */

DROP TABLE IF EXISTS `anio_ventas_v`;

/*!50001 DROP VIEW IF EXISTS `anio_ventas_v` */;
/*!50001 DROP TABLE IF EXISTS `anio_ventas_v` */;

/*!50001 CREATE TABLE  `anio_ventas_v`(
 `id_venta` int(11) ,
 `fecha` date ,
 `email` longtext ,
 `total` decimal(10,2) ,
 `metodo_pago` varchar(20) ,
 `dirreccion` longtext 
)*/;

/*Table structure for table `consulta` */

DROP TABLE IF EXISTS `consulta`;

/*!50001 DROP VIEW IF EXISTS `consulta` */;
/*!50001 DROP TABLE IF EXISTS `consulta` */;

/*!50001 CREATE TABLE  `consulta`(
 `id` int(11) ,
 `nombre` varchar(50) ,
 `apellido` varchar(50) ,
 `email` longtext ,
 `contra` longtext ,
 `telefono` longtext ,
 `rol` varchar(50) ,
 `Estado` varchar(5) 
)*/;

/*Table structure for table `consultacategorias` */

DROP TABLE IF EXISTS `consultacategorias`;

/*!50001 DROP VIEW IF EXISTS `consultacategorias` */;
/*!50001 DROP TABLE IF EXISTS `consultacategorias` */;

/*!50001 CREATE TABLE  `consultacategorias`(
 `id_categoria` int(11) ,
 `nombre_categoria` varchar(50) ,
 `descripcion` text 
)*/;

/*Table structure for table `consultaproductos` */

DROP TABLE IF EXISTS `consultaproductos`;

/*!50001 DROP VIEW IF EXISTS `consultaproductos` */;
/*!50001 DROP TABLE IF EXISTS `consultaproductos` */;

/*!50001 CREATE TABLE  `consultaproductos`(
 `ID_Producto` int(11) ,
 `Nombre_Producto` varchar(100) ,
 `nombre_categoria` varchar(50) ,
 `nombre` varchar(50) ,
 `Descripción` text ,
 `Precio` decimal(10,2) ,
 `Imagen_URL` text ,
 `Tamaño` varchar(50) ,
 `Stock` int(11) ,
 `Promoción` decimal(10,2) 
)*/;

/*Table structure for table `consulventascorreo` */

DROP TABLE IF EXISTS `consulventascorreo`;

/*!50001 DROP VIEW IF EXISTS `consulventascorreo` */;
/*!50001 DROP TABLE IF EXISTS `consulventascorreo` */;

/*!50001 CREATE TABLE  `consulventascorreo`(
 `id_venta` int(11) ,
 `fecha` date ,
 `email` longtext ,
 `total` decimal(10,2) ,
 `metodo_pago` varchar(20) ,
 `dirreccion` longtext 
)*/;

/*Table structure for table `mesventa` */

DROP TABLE IF EXISTS `mesventa`;

/*!50001 DROP VIEW IF EXISTS `mesventa` */;
/*!50001 DROP TABLE IF EXISTS `mesventa` */;

/*!50001 CREATE TABLE  `mesventa`(
 `año` int(4) ,
 `mes` int(2) ,
 `total_ventas_mensuales` bigint(21) 
)*/;

/*Table structure for table `mes_v` */

DROP TABLE IF EXISTS `mes_v`;

/*!50001 DROP VIEW IF EXISTS `mes_v` */;
/*!50001 DROP TABLE IF EXISTS `mes_v` */;

/*!50001 CREATE TABLE  `mes_v`(
 `id_venta` int(11) ,
 `fecha` date ,
 `email` longtext ,
 `total` decimal(10,2) ,
 `metodo_pago` varchar(20) ,
 `dirreccion` longtext 
)*/;

/*Table structure for table `semanaventas` */

DROP TABLE IF EXISTS `semanaventas`;

/*!50001 DROP VIEW IF EXISTS `semanaventas` */;
/*!50001 DROP TABLE IF EXISTS `semanaventas` */;

/*!50001 CREATE TABLE  `semanaventas`(
 `año` int(4) ,
 `semana` int(2) ,
 `total_ventas_semanales` bigint(21) 
)*/;

/*Table structure for table `semana_v` */

DROP TABLE IF EXISTS `semana_v`;

/*!50001 DROP VIEW IF EXISTS `semana_v` */;
/*!50001 DROP TABLE IF EXISTS `semana_v` */;

/*!50001 CREATE TABLE  `semana_v`(
 `id_venta` int(11) ,
 `fecha` date ,
 `email` longtext ,
 `total` decimal(10,2) ,
 `metodo_pago` varchar(20) ,
 `dirreccion` longtext 
)*/;

/*View structure for view anioventas */

/*!50001 DROP TABLE IF EXISTS `anioventas` */;
/*!50001 DROP VIEW IF EXISTS `anioventas` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `anioventas` AS (select year(`ventas`.`fecha`) AS `año`,count(0) AS `total_anio` from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`) group by year(`ventas`.`fecha`)) */;

/*View structure for view anio_ventas_v */

/*!50001 DROP TABLE IF EXISTS `anio_ventas_v` */;
/*!50001 DROP VIEW IF EXISTS `anio_ventas_v` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `anio_ventas_v` AS (select `ventas`.`id_venta` AS `id_venta`,`ventas`.`fecha` AS `fecha`,`usuario`.`email` AS `email`,`ventas`.`total` AS `total`,`ventas`.`metodo_pago` AS `metodo_pago`,`ventas`.`dirreccion` AS `dirreccion` from (`ventas` join `usuario` on(`usuario`.`id` = `ventas`.`id_usuario`)) where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`)) */;

/*View structure for view consulta */

/*!50001 DROP TABLE IF EXISTS `consulta` */;
/*!50001 DROP VIEW IF EXISTS `consulta` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `consulta` AS (select `usuario`.`id` AS `id`,`usuario`.`nombre` AS `nombre`,`usuario`.`apellido` AS `apellido`,`usuario`.`email` AS `email`,`usuario`.`contra` AS `contra`,`usuario`.`telefono` AS `telefono`,`usuario`.`rol` AS `rol`,`usuario`.`Estado` AS `Estado` from `usuario`) */;

/*View structure for view consultacategorias */

/*!50001 DROP TABLE IF EXISTS `consultacategorias` */;
/*!50001 DROP VIEW IF EXISTS `consultacategorias` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `consultacategorias` AS (select `categorias`.`id_categoria` AS `id_categoria`,`categorias`.`nombre_categoria` AS `nombre_categoria`,`categorias`.`descripcion` AS `descripcion` from `categorias`) */;

/*View structure for view consultaproductos */

/*!50001 DROP TABLE IF EXISTS `consultaproductos` */;
/*!50001 DROP VIEW IF EXISTS `consultaproductos` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `consultaproductos` AS (select `p`.`ID_Producto` AS `ID_Producto`,`p`.`Nombre_Producto` AS `Nombre_Producto`,`c`.`nombre_categoria` AS `nombre_categoria`,`u`.`nombre` AS `nombre`,`p`.`Descripción` AS `Descripción`,`p`.`Precio` AS `Precio`,`p`.`Imagen_URL` AS `Imagen_URL`,`p`.`Tamaño` AS `Tamaño`,`p`.`Stock` AS `Stock`,`p`.`Promoción` AS `Promoción` from ((`productos` `p` join `categorias` `c` on(`p`.`ID_Categoria` = `c`.`id_categoria`)) join `usuario` `u` on(`p`.`ID_Usuario` = `u`.`id`))) */;

/*View structure for view consulventascorreo */

/*!50001 DROP TABLE IF EXISTS `consulventascorreo` */;
/*!50001 DROP VIEW IF EXISTS `consulventascorreo` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `consulventascorreo` AS (select `ventas`.`id_venta` AS `id_venta`,`ventas`.`fecha` AS `fecha`,`usuario`.`email` AS `email`,`ventas`.`total` AS `total`,`ventas`.`metodo_pago` AS `metodo_pago`,`ventas`.`dirreccion` AS `dirreccion` from (`ventas` join `usuario` on(`ventas`.`id_usuario` = `usuario`.`id`))) */;

/*View structure for view mesventa */

/*!50001 DROP TABLE IF EXISTS `mesventa` */;
/*!50001 DROP VIEW IF EXISTS `mesventa` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `mesventa` AS (select year(`ventas`.`fecha`) AS `año`,month(`ventas`.`fecha`) AS `mes`,count(0) AS `total_ventas_mensuales` from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`) and month(`ventas`.`fecha`) = (select max(month(`ventas`.`fecha`)) from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`)) group by year(`ventas`.`fecha`),month(`ventas`.`fecha`)) */;

/*View structure for view mes_v */

/*!50001 DROP TABLE IF EXISTS `mes_v` */;
/*!50001 DROP VIEW IF EXISTS `mes_v` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `mes_v` AS (select `ventas`.`id_venta` AS `id_venta`,`ventas`.`fecha` AS `fecha`,`usuario`.`email` AS `email`,`ventas`.`total` AS `total`,`ventas`.`metodo_pago` AS `metodo_pago`,`ventas`.`dirreccion` AS `dirreccion` from (`ventas` join `usuario` on(`usuario`.`id` = `ventas`.`id_usuario`)) where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`) and month(`ventas`.`fecha`) = (select max(month(`ventas`.`fecha`)) from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`)) group by year(`ventas`.`fecha`),month(`ventas`.`fecha`),`ventas`.`id_venta`,`ventas`.`fecha`,`usuario`.`email`,`ventas`.`total`,`ventas`.`metodo_pago`,`ventas`.`dirreccion`) */;

/*View structure for view semanaventas */

/*!50001 DROP TABLE IF EXISTS `semanaventas` */;
/*!50001 DROP VIEW IF EXISTS `semanaventas` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `semanaventas` AS (select year(`ventas`.`fecha`) AS `año`,week(`ventas`.`fecha`) AS `semana`,count(0) AS `total_ventas_semanales` from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`) and week(`ventas`.`fecha`) = (select max(week(`ventas`.`fecha`)) from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`)) group by year(`ventas`.`fecha`),week(`ventas`.`fecha`)) */;

/*View structure for view semana_v */

/*!50001 DROP TABLE IF EXISTS `semana_v` */;
/*!50001 DROP VIEW IF EXISTS `semana_v` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `semana_v` AS (select `ventas`.`id_venta` AS `id_venta`,`ventas`.`fecha` AS `fecha`,`usuario`.`email` AS `email`,`ventas`.`total` AS `total`,`ventas`.`metodo_pago` AS `metodo_pago`,`ventas`.`dirreccion` AS `dirreccion` from (`ventas` join `usuario` on(`ventas`.`id_usuario` = `usuario`.`id`)) where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`) and week(`ventas`.`fecha`) = (select max(week(`ventas`.`fecha`)) from `ventas` where year(`ventas`.`fecha`) = (select max(year(`ventas`.`fecha`)) from `ventas`))) */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
