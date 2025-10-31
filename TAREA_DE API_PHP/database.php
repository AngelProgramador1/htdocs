<?php
// Elimina el archivo de la base de datos si existe para empezar de cero
if (file_exists('database.sqlite')) {
    unlink('database.sqlite');
}

try {
    // Crea una nueva conexión a la base de datos SQLite
    $pdo = new PDO('sqlite:database.sqlite');
    // Configura el modo de error para lanzar excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crea la tabla de usuarios
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL
    )");

    // Inserta un usuario de ejemplo
    $username = 'admin';
    $password = password_hash('password', PASSWORD_DEFAULT); // Siempre hashea las contraseñas

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    echo "Base de datos 'database.sqlite' y tabla 'users' creadas exitosamente." . PHP_EOL;
    echo "Usuario de prueba creado: admin / password" . PHP_EOL;

} catch (PDOException $e) {
    // Maneja los errores de la base de datos
    echo "Error en la base de datos: " . $e->getMessage() . PHP_EOL;
}
?>