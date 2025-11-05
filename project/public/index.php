<?php

require_once __DIR__ . '/autoload.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - eRead</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Biblioteca Digital - eRead</h1>
            <nav>
                <a href="index.php" class="nav-link active">Inicio</a>
                <a href="books.php" class="nav-link">Libros</a>
                <a href="authors.php" class="nav-link">Autores</a>
            </nav>
        </header>

        <main>
            <section class="welcome">
                <h2>Bienvenido a la Biblioteca Digital</h2>
                <p>Gestiona tu colección de libros y autores de manera fácil y eficiente.</p>
                
                <div class="features">
                    <div class="feature-card">
                        <h3>📖 Libros</h3>
                        <p>Gestiona tu catálogo de libros: crear, editar, eliminar y filtrar por autor o categoría.</p>
                        <a href="books.php" class="btn btn-primary">Ver Libros</a>
                    </div>
                    
                    <div class="feature-card">
                        <h3>✍️ Autores</h3>
                        <p>Administra la información de los autores de tu biblioteca.</p>
                        <a href="authors.php" class="btn btn-primary">Ver Autores</a>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Biblioteca Digital eRead. Todos los derechos reservados.</p>
        </footer>
    </div>
</body>
</html>

