<?php
session_start();

// Si el usuario no ha iniciado sesión, redirigir a la página de login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <img src="https://upload.wikimedia.org/wikipedia/commons/1/17/Google-flutter-logo.png" alt="Flutter Bird" width="100">
        <p><b>Angel sera del top 1% de los programadores/p></b></p>
        <p>C.C: 1043649830</p>
        <h1>Bienvenido a tu Panel de Control, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Este es un espacio seguro y protegido.</p>
        <a href="api/logout.php" class="logout-btn">Cerrar Sesión</a>
    </div>
</body>
</html>