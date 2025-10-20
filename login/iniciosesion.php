<?php
$usuario_guardado = $_COOKIE['user_cookie'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <form method ="POST" action = "sesion2.php">
        <label for "usuario"> Usuario: </label><br>
        <input type="text" id="usuario" name ="usuario" required>
        <label for "password"> Contraseña: </label><br>
        <input type="password" id="password" name ="password" required>
        <label>
            <input type="checkbox" name="recordarme"> Recuerdame 
        </label><br>
        <button type ="submit">Ingresar</button>
    </form>
</body>
</html>