<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error de inicio de sesion</title>
</head>
<body>
    <h2>Error</h2>
    <p><?php echo isset($_GET['error'])? htmlspecialchars($_GET['error']):'Ocurrio un error inesperado';?></p>
    <a href="iniciosesion.php">Regresar</a>
</body>
</html>