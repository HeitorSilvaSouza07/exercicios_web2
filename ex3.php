<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Rendimento do Aluno</title>
</head>
<body>
    <form method="POST" action="">
        <label>Nota 1:</label>
        <input type="text" name="nota1"><br>
        <label>Nota 2:</label>
        <input type="text" name="nota2"><br>
        <label>Nota 3:</label>
        <input type="text" name="nota3"><br>
        <button type="submit" name="calcular">CALCULAR</button>
</form>


<?php
if(isset($_POST['calcular'])) {
    $n1 = $_POST['nota1'];
    $n2 = $_POST['nota2'];
    $n3 = $_POST['nota3'];

    //Processamento
    $media = ($n1 + $n2 + $n3) / 3;
    if ($media < 4) {
      echo "<p style='color: red; '>Reprovado!</p>";  
   
    }
    
    elseif ($media >=4 and $media <6){
        echo "<p style='color: yellow; '>Exame!</p>";  
    
    }

    else {
        echo "<p style='color: green; '>Aprovado!</p>";  
     
    }

   
    echo"<h3>";
    echo "Media do Aluno: " .round($media);
    
    
}

?>
</body>
</html>