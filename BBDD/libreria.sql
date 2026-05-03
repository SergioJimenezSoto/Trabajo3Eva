CREATE DATABASE IF NOT EXISTS libreria;
USE libreria;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    color_fondo VARCHAR(7) DEFAULT '#ffffff'
);

CREATE TABLE publicaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL, -- 'Libro' o 'Revista'
    titulo VARCHAR(100) NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    dato_extra VARCHAR(100) -- Autor para libros, Edición para revistas
);