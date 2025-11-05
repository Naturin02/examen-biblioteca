<?php

require_once __DIR__ . '/autoload.php';

use App\Interfaces\AuthorController;

$controller = new AuthorController();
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
    <title>Autores - Biblioteca Digital</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Biblioteca Digital - eRead</h1>
            <nav>
                <a href="index.php" class="nav-link">Inicio</a>
                <a href="books.php" class="nav-link">Libros</a>
                <a href="authors.php" class="nav-link active">Autores</a>
            </nav>
        </header>

        <main>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                    $messages = [
                        'created' => 'Autor creado exitosamente',
                        'updated' => 'Autor actualizado exitosamente',
                        'deleted' => 'Autor eliminado exitosamente'
                    ];
                    echo $messages[$_GET['success']] ?? 'Operación realizada con éxito';
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php
                    $messages = [
                        'not_found' => 'Autor no encontrado',
                        'delete_failed' => 'Error al eliminar el autor'
                    ];
                    echo $messages[$_GET['error']] ?? 'Ha ocurrido un error';
                    ?>
                </div>
            <?php endif; ?>

            <?php if ($action === 'create' || $action === 'store'): ?>
                <h2>Registrar Nuevo Autor</h2>
                <form method="POST" action="authors.php?action=store" class="form">
                    <?php if (isset($data['errors']['name'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['name']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="name">Nombre *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?= htmlspecialchars($data['old']['name'] ?? '') ?>">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="authors.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            <?php elseif ($action === 'edit' || $action === 'update'): ?>
                <h2>Editar Autor</h2>
                <form method="POST" action="authors.php?action=update&id=<?= $data['author']['id'] ?>" class="form">
                    <?php if (isset($data['errors']['general'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['general']) ?></div>
                    <?php endif; ?>

                    <?php if (isset($data['errors']['name'])): ?>
                        <div class="error"><?= htmlspecialchars($data['errors']['name']) ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="name">Nombre *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?= htmlspecialchars($data['author']['name']) ?>">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <a href="authors.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            <?php else: ?>
                <div class="page-header">
                    <h2>Gestión de Autores</h2>
                    <a href="authors.php?action=create" class="btn btn-primary">Nuevo Autor</a>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['authors'])): ?>
                            <tr>
                                <td colspan="3" class="text-center">No hay autores registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['authors'] as $author): ?>
                                <tr>
                                    <td><?= $author['id'] ?></td>
                                    <td><?= htmlspecialchars($author['name']) ?></td>
                                    <td class="actions">
                                        <a href="authors.php?action=edit&id=<?= $author['id'] ?>" class="btn btn-sm btn-edit">Editar</a>
                                        <a href="authors.php?action=delete&id=<?= $author['id'] ?>" 
                                           class="btn btn-sm btn-delete" 
                                           onclick="return confirm('¿Está seguro de eliminar este autor?')">Eliminar</a>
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

