-- Base de datos para Biblioteca Digital eRead
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Tabla de autores
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de libros
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author_id INT NOT NULL,
    category VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE CASCADE,
    INDEX idx_author (author_id),
    INDEX idx_category (category),
    INDEX idx_year (year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de ejemplo (opcional)
INSERT INTO authors (name) VALUES 
('Gabriel García Márquez'),
('Mario Vargas Llosa'),
('Isabel Allende'),
('Jorge Luis Borges'),
('Julio Cortázar');

INSERT INTO books (title, author_id, category, year) VALUES 
('Cien años de soledad', 1, 'Realismo mágico', 1967),
('La ciudad y los perros', 2, 'Novela', 1963),
('La casa de los espíritus', 3, 'Realismo mágico', 1982),
('El Aleph', 4, 'Cuento', 1949),
('Rayuela', 5, 'Novela experimental', 1963);

