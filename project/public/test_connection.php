<?php

$host = "localhost";

$db = "library_db";

$user = "root";

$pass = "";


// Opcional si usas XAMPP con puerto por defecto 3306
$dsn = "mysql:host=$host;dbname=$db;charset=utf8";


try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2 style='color:green;'>✅ Conexión exitosa a la base de datos</h2>";
} catch (PDOException $e) {
    echo "<h2 style='color:red;'>❌ Error de conexión:</h2>";
    echo $e->getMessage();
}
?>



