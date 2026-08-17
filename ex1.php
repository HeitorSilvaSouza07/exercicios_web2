<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Numeros Antecessor e Sucessor</title>
</head>
<body>
    <form method="POST" action="">
        <label>Digite algum número: </label>
        <input type="text" name="num"><br>
        <button type="submit" name="calcular">CALCULAR</button>
    </form>


<?php
if(isset($_POST['calcular'])) {
    $num = $_POST['num'];

 $ante = ($num - 1);
 $suce = ($num + 1);

echo "Numero escolhido: " .($num);

echo " Antecessor: " .($ante);

echo " Sucessor: " .($suce);

}

?>
</body>
</html>