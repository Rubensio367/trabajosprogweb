<?php
session_start();
if (!isset($_SESSION['usuario'])){
    if(isset($_COOKIE['user_cookie'])){
        $_SESSION['usuario'] = $_COOKIE['user_cookie'];
    }else{
            header("Location: iniciosesion.php");
    exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
</head>
<body>
    <h2> Bienvenido, <?php echo ($_SESSION['usuario']); ?>! </h2>
    <form action ="cerrar_sesion.php">
        <button type="submit">
            Cerrar Sesion
        </button>
    </form>
</body>
</html>