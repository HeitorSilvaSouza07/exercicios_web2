<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Três Números</title>
</head>
<body>
    <form method="POST" action="">
        <label>Digite o valor do seu salário: </label>
        <input type="text" name="salario"><br>

        <button type="submit" name="calcular">CALCULAR</button>
    </form>

<?php
if(isset($_POST['calcular'])) {
    $salario = $_POST['salario'];

    $salariomin = $salario / 1621.00;

if ($salario >= 1621 && <= 2430) {
    $inss = $salario * 0.075;
    $salarioliquid = $salario - $inss;
    $situacao = ("Você recebe " .($salariomin). " salário minímo; Seu salário bruto é de: " .($salario). "; O INSS descontado é de: " .($inss). "; E seu Salário Liquído é:  " .($salarioliquid));
}

elseif ($salario > 2430 && <= 3240) {
    $inss = $salario * 0.9;
    $salarioliquid = $salario - $inss;
    $situacao = ("Você recebe " .($salariomin). " salário minímo; Seu salário bruto é de: " .($salario). "; O INSS descontado é de: " .($inss). "; E seu Salário Liquído é:  " .($salarioliquid));
}

elseif ($salario > 3240 && <= 4860) {
    $inss = $salario * 0.12;
    $salarioliquid = $salario - $inss;
    $situacao = ("Você recebe " .($salariomin). " salário minímo; Seu salário bruto é de: " .($salario). "; O INSS descontado é de: " .($inss). "; E seu Salário Liquído é:  " .($salarioliquid));
}

elseif ($salario > 4860) {
    $inss = $salario * 0.14;
    $salarioliquid = $salario - $inss;
    $situacao = ("Você recebe " .($salariomin). " salário minímo; Seu salário bruto é de: " .($salario). "; O INSS descontado é de: " .($inss). "; E seu Salário Liquído é:  " .($salarioliquid));
}

else {
    $salarioliquid = $salario;
    $situacao = ("Você recebe menos que um salário minímo; Seu salário bruto é de: " .($salario). "; Você não tem INSS descontado; E seu Salário Liquído é:  " .($salarioliquid));
}

echo " ".($situacao);

}
?>
</body>
</html>