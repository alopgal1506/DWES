CREATE DATABASE IF NOT EXISTS banco CHARACTER SET utf8mb4  COLLATE utf8mb4_unicode_ci;

USE banco;

DROP TABLE IF EXISTS cliente;

CREATE TABLE cliente (
    DNI VARCHAR(9) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    direccion VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL
);

INSERT INTO cliente (DNI, nombre, direccion, telefono) VALUES
('12345678A', 'Ana López', 'Calle Sevilla 10', '600123456'),
('23456789B', 'Juan García', 'Avenida Madrid 25', '611234567'),
('34567890C', 'María Pérez', 'Calle Sol 8', '622345678'),
('45678901D', 'Pedro Sánchez', 'Avenida Andalucía 15', '633456789');

/*Ejecutar Script
docker exec -i mysql_db mysql -u root -proot < baseDeDatos.sql

Borrarlo en el caso de que exista
docker exec mysql_db mysql -u root -proot -e "DROP DATABASE IF EXISTS banco;"

Comprobar que se ha creado correctamente
docker exec -i mysql_db mysql -u root -proot -e "USE banco; SHOW TABLES; SELECT * FROM cliente;"
*/