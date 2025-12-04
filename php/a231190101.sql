USE a231190101;

DROP TABLE IF EXISTS t_plantas;

CREATE TABLE t_plantas (
    id_planta INT AUTO_INCREMENT,
    nombre VARCHAR(150),
    tipo VARCHAR(150),
    precio DECIMAL(10,2),
    stock INT,
    PRIMARY KEY(id_planta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO t_plantas (nombre, tipo, precio, stock) VALUES
('Helecho Boston', 'Planta de sombra', 120.00, 40),
('Suculenta Jade', 'Suculenta', 75.50, 120),
('Cactus San Pedro', 'Cactus', 90.00, 80),
('Lavanda Francesa', 'Aromática', 150.00, 60),
('Pothos Golden', 'Interior', 110.00, 95);

-- PROCEDIMIENTOS
DROP PROCEDURE IF EXISTS sp_mostrar_plantas;
DELIMITER $$
CREATE PROCEDURE sp_mostrar_plantas()
BEGIN
    SELECT * FROM t_plantas ORDER BY nombre;
END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_insertar_planta;
DELIMITER $$
CREATE PROCEDURE sp_insertar_planta(
    IN n VARCHAR(150),
    IN t VARCHAR(150),
    IN p DECIMAL(10,2),
    IN s INT
)
BEGIN
    INSERT INTO t_plantas(nombre,tipo,precio,stock)
    VALUES(n,t,p,s);
END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_actualizar_planta;
DELIMITER $$
CREATE PROCEDURE sp_actualizar_planta(
    IN n VARCHAR(150),
    IN t VARCHAR(150),
    IN p DECIMAL(10,2),
    IN s INT,
    IN id INT
)
BEGIN
    UPDATE t_plantas SET nombre=n,tipo=t,precio=p,stock=s WHERE id_planta=id;
END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_eliminar_planta;
DELIMITER $$
CREATE PROCEDURE sp_eliminar_planta(IN id INT)
BEGIN
    DELETE FROM t_plantas WHERE id_planta=id;
END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_obtener_planta;
DELIMITER $$
CREATE PROCEDURE sp_obtener_planta(IN id INT)
BEGIN
    SELECT * FROM t_plantas WHERE id_planta=id;
END $$
DELIMITER ;
