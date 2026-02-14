<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Document</title>
</head>
<body>



<?php 

$aleacomi = rand(1,3);
$aleasobre = rand(1,3);
$aleabebi = rand(1,3);

$comida = '';
$sobre = '';
$bebida='';

$comcal;

$sobrecal;

$bebical;

switch($aleacomi){
    case 1:
    $comida = 'Vegetariano';
    $comcal= 180;
    break;
    case 2:
    $comida = 'Peixe';
    $comcal = 230;
    break;
    case 3:
    $comida = 'Frango';
    $comcal = 250;
    break;
}

switch($aleasobre){
    case 1:
    $sobre = 'Abacaxi';
    $sobrecal= 75;
    break;
    case 2:
    $sobre = 'Sorvete Diet';
    $sobrecal = 110;
    break;
    case 3:
    $sobre = 'Mousse Diet';
    $sobrecal = 170;
    break;
}

switch($aleabebi){
    case 1:
    $bebida = 'Chá';
    $bebical= 20;
    break;
    case 2:
    $bebida = 'Suco de Laranja';
    $bebical = 70;
    break;
    case 3:
    $bebida = 'Suco de Melão';
    $bebical = 100;
    break;
}

$totalcal = $comcal + $sobrecal + $bebical;
?>
<p class="vermelho">
<?php 
echo '----------------------------------------------------------';
echo '<br>';
echo ' | Prato |' , ' Calorias |' , ' Sobremesa |',' Calorias |',' Bebidas |',' Calorias |'; 
echo '<br>';
echo '----------------------------------------------------------';
?>
</p>
<p class=center>

<?php
echo '----------------------------------------------------------';
echo '<br>';

echo '| Vegetariano ', '| 180 ', '| Abacaxi ', '| 75 ' , '| Chá ', '| 20 |';
echo '<br>';

echo '----------------------------------------------------------';
echo '<br>';

echo ' | Peixe ', '| 230 ' , '| Sorvete Diet ', '| 110 ' , '| Suco de Laranja ', '| 70 |';

echo '<br>';
echo '----------------------------------------------------------';
echo'<br>';

echo '| Frango ' , '| 250 ', '| Mousse Diet ', '| 170 ' , '| Suco de Melão ', '| 100 |';

echo '<br>';
echo '----------------------------------------------------------';

echo '<br>';
echo '<br>';

echo 'Prato : ', $comida;
echo '<br>';
echo 'Sobremesa : ', $sobre;
echo '<br>';
echo 'Bebida : ', $bebida;
echo '<br>'; 
echo 'Total de calorias : ', $totalcal;


?>
</p>

</body>
</html>