
<?php
$nome = 'Rafael Augusto';
$anodenascimento = 2004;
$anoatual = 2020;
$idadeano = $anoatual - $anodenascimento;
$idademes = $idadeano * 12;
$idadesemana = $idademes * 4;
$idadedia = $idadesemana * 7;

echo 'Sua idade atual : ' , $idadeano;
echo '<br>';
echo 'Sua idade em mesês : ' , $idademes;
echo '<br>';
echo 'Sua idade em semanas : ' , $idadesemana;
echo '<br>';
echo 'Sua idade em dia : ' , $idadedia;
?>

