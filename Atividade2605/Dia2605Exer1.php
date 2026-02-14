
<?php
$hora = 40;
$semanas = 4;
$salhora = 7;
$salariomes = ($hora * $semanas) * $salhora;
$horaextra = 32;
$salhoraextra = $salhora + ($salhora * 0.5);
$salarioextra = $horaextra * $salhoraextra;
$salariototal = $salariomes + $salarioextra;

echo 'Salario Mensal (Com extra) : ' ,$salariototal;
?>


