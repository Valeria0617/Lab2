<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>

    <form action="IMC.php" method="post">
    <input type="text" name="peso" placeholder="Peso (kg)">
    <input type="text" name="altura" placeholder="Altura (m)">
    <input type="submit" value="Calcular IMC">
</form>

    <?php 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];  

    $imc = ($peso/($altura*$altura));

    echo "<p id='resultado'>Su IMC es: " . round($imc, 2) . "</p>";

    if ($imc < 18.5) {
        echo "<p id='categ'>Ud pertenece a la Categoría de: Bajo peso</p>";
    } else
    if ($imc >= 18.5 && $imc < 25) {
        echo "<p id='categ'>Ud pertenece a la Categoría de: Peso normal</p>";
    } else 
    if ($imc >= 25 && $imc < 30) {
        echo "<p id='categ'>Ud pertenece a la Categoría de: Sobrepeso</p>";
    } else {
        echo "<p id='categ'>Ud pertenece a la Categoría de: Obesidad</p>";
    }
}
?>
</body>
</html>