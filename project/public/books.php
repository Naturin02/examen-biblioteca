<?php

require_once __DIR__ . '/autoload.php';

use App\Interfaces\BookController;

$controller = new BookController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'store') {
        $data = $controller->store();
    } elseif ($action === 'update' && $id > 0) {
        $data = $controller->update($id);
    }
} elseif ($action === 'delete' && $id > 0) {
    $controller->delete($id);
    exit;
} else {
    if ($action === 'create') {
        $data = $controller->create();
    } elseif ($action === 'edit' && $id > 0) {
        $data = $controller->edit($id);
    } else {
        $data = $controller->index();
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros - Biblioteca Digital</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Biblioteca Digital - eRead</h1>
            <nav>
                <a href="index.php" class="nav-link">Inicio</a>
                <a href="books.php" class="nav-link active">Libros</a>
                <a href="authors.php" class="nav-link">Autores</a>
            </nav>
        </header>

        <main>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                    $messages = [
                        'created' => 'Libro creado exitosamente',
                        'updated' => 'Libro actualizado exitosamente',
                        'deleted' => 'Libro eliminado exitosamente'
                    ];
                    echo $messages[$_GET['success']] ?? 'Operación realizada con éxito';
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php
                    $messages = [
                        'not_found' => 'Libro no encontrado',
                        'delete_failed' => 'Error al eliminar el libro'
                    ];
                    echo $messages[$_GET['error']] ?? 'Ha ocurrido un error';
                    ?>
                </div>
            <?php endif; ?>

            <?php if ($action === 'create' || $action === 'store'): ?>
                <h2>Registrar Nuevo Libro</h2>
                <form method="POST" action="books.php?action=store" class="form">
                    <?php if (isset($data['errors']['title'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['title']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="title">Título *</label>
                        <input type="text" id="title" name="title" required 
                               value="<?= htmlspecialchars($data['old']['title'] ?? '') ?>">
                    </div>

                    <?php if (isset($data['errors']['author_id'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['author_id']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="author_id">Autor *</label>
                        <select id="author_id" name="author_id" required>
                            <option value="">Seleccione un autor</option>
                            <?php foreach ($data['authors'] as $author): ?>
                                <option value="<?= $author['id'] ?>" 
                                        <?= (isset($data['old']['author_id']) && $data['old']['author_id'] == $author['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($author['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (isset($data['errors']['category'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['category']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="category">Categoría *</label>
                        <input type="text" id="category" name="category" required 
                               value="<?= htmlspecialchars($data['old']['category'] ?? '') ?>">
                    </div>

                    <?php if (isset($data['errors']['year'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['year']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="year">Año *</label>
                        <input type="number" id="year" name="year" required min="1000" 
                               max="<?= date('Y') ?>" value="<?= htmlspecialchars($data['old']['year'] ?? '') ?>">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="books.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            <?php elseif ($action === 'edit' || $action === 'update'): ?>
                <h2>Editar Libro</h2>
                <form method="POST" action="books.php?action=update&id=<?= $data['book']['id'] ?>" class="form">
                    <?php if (isset($data['errors']['general'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['general']) ?></div>
                    <?php endif; ?>

                    <?php if (isset($data['errors']['title'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['title']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="title">Título *</label>
                        <input type="text" id="title" name="title" required 
                               value="<?= htmlspecialchars($data['book']['title']) ?>">
                    </div>

                    <?php if (isset($data['errors']['author_id'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['author_id']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="author_id">Autor *</label>
                        <select id="author_id" name="author_id" required>
                            <option value="">Seleccione un autor</option>
                            <?php foreach ($data['authors'] as $author): ?>
                                <option value="<?= $author['id'] ?>" 
                                        <?= $data['book']['author_id'] == $author['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($author['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (isset($data['errors']['category'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['category']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="category">Categoría *</label>
                        <input type="text" id="category" name="category" required 
                               value="<?= htmlspecialchars($data['book']['category']) ?>">
                    </div>

                    <?php if (isset($data['errors']['year'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['year']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="year">Año *</label>
                        <input type="number" id="year" name="year" required min="1000" 
                               max="<?= date('Y') ?>" value="<?= htmlspecialchars($data['book']['year']) ?>">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <a href="books.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            <?php else: ?>
                <div class="page-header">
                    <h2>Gestión de Libros</h2>
                    <a href="books.php?action=create" class="btn btn-primary">Nuevo Libro</a>
                </div>

                <div class="filters">
                    <form method="GET" action="books.php" class="filter-form">
                        <div class="form-group">
                            <label for="author_id">Filtrar por Autor:</label>
                            <select id="author_id" name="author_id" onchange="this.form.submit()">
                                <option value="">Todos los autores</option>
                                <?php foreach ($data['authors'] as $author): ?>
                                    <option value="<?= $author['id'] ?>" 
                                            <?= (isset($_GET['author_id']) && $_GET['author_id'] == $author['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($author['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="category">Filtrar por Categoría:</label>
                            <select id="category" name="category" onchange="this.form.submit()">
                                <option value="">Todas las categorías</option>
                                <?php foreach ($data['categories'] as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" 
                                            <?= (isset($_GET['category']) && $_GET['category'] === $cat) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <a href="books.php" class="btn btn-secondary">Limpiar Filtros</a>
                    </form>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['books'])): ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay libros registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['books'] as $book): ?>
                                <tr>
                                    <td><?= $book['id'] ?></td>
                                    <td><?= htmlspecialchars($book['title']) ?></td>
                                    <td><?= htmlspecialchars($book['author_name'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($book['category']) ?></td>
                                    <td><?= $book['year'] ?></td>
                                    <td class="actions">
                                        <a href="books.php?action=edit&id=<?= $book['id'] ?>" class="btn btn-sm btn-edit">Editar</a>
                                        <a href="books.php?action=delete&id=<?= $book['id'] ?>" 
                                           class="btn btn-sm btn-delete" 
                                           onclick="return confirm('¿Está seguro de eliminar este libro?')">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2024 Biblioteca Digital eRead. Todos los derechos reservados.</p>
        </footer>
    </div>
</body>
</html>

