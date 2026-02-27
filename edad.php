<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<h1>Calculadora de Edad</h1>";
    $edad = 17;

//calcular las horas dias y minutos de una persona
    $dias = $edad*365;
    $semanas = $edad*52;
    $horas = $dias*24;
    $minutos = $horas*60;
    $segundos = $minutos*60;
    echo "<p>Usted ha vivido aprox.:".$semanas." semanas  ,".$dias."  dias  , ".$horas." horas , ".$minutos." minutos , ".$segundos." segundos</p>";

    $edadP =  $edad-7;
    $diasP = $edadP*365;
    $horasP = $diasP*3;
    $minutosP = $horasP*60;
    $segundosP = $minutosP*60;
    echo "<p>Si desde los 7 años usa pantallas tiene un timpo de pantalla de aprox.: ".$horasP." horas , ".$minutosP." minutos , ".$segundosP." segundos</p>";
    ?>
</body>
</html>