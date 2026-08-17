<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Area do Quadrado</title>
</head>
<body>
    <form method="POST" action="">
        <label>Digite o tamanho dos lados do quadrado: </label>
        <input type="text" name="quad"><br>
        <button type="submit" name="calcular">CALCULAR ÁREA</button>
    </form>

<?php
if(isset($_POST['calcular'])) {
    $quad = $_POST['quad'];

$ladoquad =  $quad * $quad;

$area = ( $ladoquad );

echo "Tamanho do lado do quadrado: " .($quad);

echo " Área: " .($area);

}
?>
</body>
</html>