<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Area do Triangulo</title>
</head>
<body>
    <form method="POST" action="">
        <label>Digite o tamanho dos lados do triângulo: </label>
        <input type="value" name="tri"><br>
        <button type="submit" name="calcular">CALCULAR ÁREA</button>
    </form>

<?php
if(isset($_POST['calcular'])) {
    $tri = $_POST['tri'];

$ladoquad =  $tri * $tri;

 $area = ( $ladoquad * 1.73 ) / 4;


echo "Tamanho do lado do triângulo: " .($tri);

echo " Área: " . ($area);

}
?>
</body>
</html>