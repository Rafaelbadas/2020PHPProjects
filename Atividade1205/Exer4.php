<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sty.css">
    <title>Document</title>
</head>
<body>

<?php
$nome = 'Carlos Augusto';
$salario = 6321;
$ferias = $salario / 3;
$decimoter = $salario * 2;
$salarioanu = $salario * 12;
$decimals = 1;
?>


<p>
<?php echo 'Nome do funcionario: ', $nome;
    echo '<br>';
    echo 'Salário Mensal: ', number_format($salario, 2, ',', '.');
    echo '<br>';
    echo 'Férias: ' ,number_format($ferias, 2, ',', '.');
    echo '<br>';
    echo 'Décimo terceiro: ',number_format($decimoter,2, ',', '.');
    echo '<br>';
    echo 'Salário Anual: ', number_format($salarioanu, 2, ',', '.');
?>
</p>



</body>
</html>