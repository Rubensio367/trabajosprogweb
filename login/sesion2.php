<?php 
session_start();
 $usuario_bd = "ElChris";
 $password_bd = "12345";

 $usuario = $_POST['usuario'];
 $password = $_POST['password'];

 $recordarme = isset($_POST['recordarme']);
 if($usuario == $usuario_bd && $password == $password_bd){
    $_SESSION ['usuario'] = $usuario;
    if($recordarme){
      $expiracion = time() + (86400 * 30);
      setcookie('user_cookie', $usuario, $expiracion,"/");
    }
    header("Location:inicio.php");
    exit();    
 }else{
    header("Location:error.php");
    exit();
 }
?>