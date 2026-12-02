CREATE DATABASE IF NOT EXISTS escuela CHARACTER SET utf8 COLLATE utf8_general_ci;
USE escuela;

CREATE TABLE horario (
    dia  VARCHAR(20) PRIMARY KEY,
    primera VARCHAR(50) NOT NULL,
    segunda VARCHAR(50) NOT NULL,
    tercera VARCHAR(50) NOT NULL,
    cuarta VARCHAR(50) NOT NULL,
    quinta VARCHAR(50) NOT NULL,
    sexta VARCHAR(50) NOT NULL
);

INSERT INTO horario (dia, primera, segunda, tercera, cuarta, quinta, sexta) VALUES 
('Lunes', 'Matemáticas', 'Lengua', 'Inglés', 'Historia', 'Biología', 'Física'),
('Martes', 'Lengua', 'Matemáticas', 'Física', 'Inglés', 'Historia', 'Biología'),
('Miércoles', 'Inglés', 'Historia', 'Matemáticas', 'Lengua', 'Física', 'Biología'),
('Jueves', 'Biología', 'Física', 'Lengua', 'Matemáticas', 'Inglés', 'Historia'),
('Viernes', 'Historia', 'Inglés', 'Biología', 'Física', 'Matemáticas', 'Lengua');

/*Ejecutar Script
docker exec -i mysql_db mysql -u root -proot < baseDeDatos.sql

Borrarlo en el caso de que exista
docker exec mysql_db mysql -u root -proot -e "DROP DATABASE IF EXISTS banco;"

Comprobar que se ha creado correctamente
docker exec -i mysql_db mysql -u root -proot -e "USE banco; SHOW TABLES; SELECT * FROM cliente;"
*/