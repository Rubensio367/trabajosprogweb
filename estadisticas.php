<?php
    $alumnos = ["Maria","Ivan","Joaquin","Valeria","Valentina","Daniel","Rodrigo","George","Luis"];
    $cal_recibidas = [];
    foreach ($alumnos as $alumno){
        $nombre = "cbo" . $alumno;
    if (isset ($_POST[$nombre])){
        $cal = $_POST[$nombre];
        $cal_recibidas [$alumno] = $cal;
        }
    }
    $cal_numero = [];
    $aprobados = 0;
    $reprobados = 0;
    $np = 0;
    $suma_total = 0;
    $total_alumno = count($alumnos);

    foreach($cal_recibidas as $calif){
        if($calif === "NP"){
            $np ++;
            continue;
        }
        $nota = (int)$calif;
        $cal_numero[] = $nota;
        $suma_total += $nota;
        if($nota >= 6){
            $aprobados++;
        }
        else{
            $reprobados++;
        }
    }
    $calificados = count($cal_numero);
    $promedio =0;
    if ($calificados>0){
        $promedio= $suma_total/$calificados;
    }
    $porc_aprobados = 0;
    $porc_reprobados = 0;

    if ($calificados > 0){
        $porc_aprobados = ($aprobados/$calificados)*100;
        $porc_reprobados = ($reprobados/$calificados)*100;
    }
    $mejor_cal = "N/A" ;
    $peor_cal = "N/A"; 
    if($calificados > 0){
        $mejor_cal = max($cal_numero);
        $peor_cal = min($cal_numero);
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadisticas de calificaciones</title>
    <style>
        li {
            font-size: 30px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h1{
            font-size:40px;
        }
    </style>
</head>
<body>
    <h1>Estadisticas</h1>
    <ul>
        <li>Promedio grupal: <?php echo number_format($promedio , 2); ?></li>
        <li>Mejor calificació: <?php echo $mejor_cal?></li>
        <li>Peor calificación: <?php echo $peor_cal?></li>
        <li>Total aprobados: <?php echo $aprobados;?> (<?php echo number_format($porc_aprobados, 2);?>%)</li>
        <li>Total reprobados: <?php echo $reprobados;?> (<?php echo number_format($porc_reprobados, 2);?>%)</li>
        <li>No presentaron: <?php echo $np;?></li>
        <p> <a href="calificaciones.php">Volver al ingreso de calificaciones </a> </p>
</body>
</html>
