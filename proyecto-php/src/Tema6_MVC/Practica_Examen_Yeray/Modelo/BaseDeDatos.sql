CREATE DATABASE IF NOT EXISTS biblioteca
  CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE biblioteca;

CREATE TABLE IF NOT EXISTS libro (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  autor VARCHAR(80) NOT NULL,
  editorial VARCHAR(60),
  anio INT
);

INSERT INTO libro (titulo, autor, editorial, anio) VALUES
('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Alfaguara', 1605),
('La sombra del viento', 'Carlos Ruiz Zafón', 'Planeta', 2001),
('Cien años de soledad', 'Gabriel García Márquez', 'Debolsillo', 1967);

/*Ejecutar Script
docker exec -i mysql_db mysql -u root -proot < BaseDeDatos.sql

Borrarlo en el caso de que exista
docker exec mysql_db mysql -u root -proot -e "DROP DATABASE IF EXISTS banco;"

Comprobar que se ha creado correctamente
docker exec -i mysql_db mysql -u root -proot -e "USE biblioteca; SHOW TABLES; SELECT * FROM libro;"
*/