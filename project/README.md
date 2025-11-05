# Biblioteca Digital - eRead

Sistema de gestión de biblioteca digital desarrollado con Clean Architecture y Patrón Facade.

## 🏗️ Estructura del Proyecto

```
project/
├── app/
│   ├── entities/          # Entidades de dominio (Book, Author)
│   ├── usecases/          # Casos de uso (CRUD)
│   └── interfaces/        # Controladores
├── infra/
│   ├── database/          # Conexión PDO y repositorios
│   └── facade/            # LibraryFacade
├── config/                # Configuración de base de datos
└── public/                # Punto de entrada público
    ├── css/               # Estilos CSS
    └── views/             # Vistas HTML (integradas en PHP)
```

## 📋 Requisitos

- PHP >= 7.4
- MySQL >= 5.7
- Servidor web (Apache/Nginx) o PHP built-in server

## 🚀 Instalación

1. **Configurar base de datos:**
   
   Edita el archivo `config/database.php` con tus credenciales:
   ```php
   return [
       'host' => 'localhost',
       'dbname' => 'library_db',
       'username' => 'tu_usuario',
       'password' => 'tu_contraseña'
   ];
   ```

2. **Crear base de datos y tablas:**
   
   Ejecuta el script SQL incluido:
   ```bash
   mysql -u tu_usuario -p < database.sql
   ```
   
   O importa manualmente el archivo `database.sql` desde tu cliente MySQL.

4. **Configurar servidor web:**
   
   Apunta el document root de tu servidor web a la carpeta `public/` o configura un virtual host.

   Para desarrollo local con PHP built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```

## 🎯 Funcionalidades

### Libros
- ✅ Crear libro
- ✅ Listar libros
- ✅ Editar libro
- ✅ Eliminar libro
- ✅ Filtrar por autor
- ✅ Filtrar por categoría

### Autores
- ✅ Crear autor
- ✅ Listar autores
- ✅ Editar autor
- ✅ Eliminar autor

### Validaciones
- ✅ Campos obligatorios
- ✅ Validación de año (1000 - año actual)
- ✅ Validación de autor existente

## 🏛️ Arquitectura

### Clean Architecture
El proyecto sigue los principios de Clean Architecture:
- **Entities**: Clases de dominio puras (Book, Author)
- **Use Cases**: Lógica de negocio y validaciones
- **Interfaces**: Controladores que manejan HTTP
- **Infrastructure**: Acceso a datos (repositorios, PDO)

### Patrón Facade
La clase `LibraryFacade` proporciona una interfaz simplificada para acceder a todos los casos de uso, ocultando la complejidad del sistema.

## 📝 Uso del Facade

```php
use Infra\Facade\LibraryFacade;

$facade = new LibraryFacade();

// Obtener todos los libros
$books = $facade->getBooks();

// Crear un libro
$result = $facade->addBook('Título', 1, 'Categoría', 2024);

// Filtrar libros por autor
$books = $facade->filterBooksByAuthor(1);
```

## 🎨 Frontend

El frontend está construido con HTML y CSS puro, sin frameworks externos. Incluye:
- Diseño moderno y responsive
- Navegación intuitiva
- Formularios con validación
- Mensajes de éxito/error
- Tablas interactivas

## 📄 Licencia

Este proyecto es de uso educativo.

