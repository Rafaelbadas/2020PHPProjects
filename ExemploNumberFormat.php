<?php

echo 'Função Number Format';
echo '<br>';
echo '<br>';

$numero = 1234.56;
echo 'Número sem formatação' + $numero;
echo '<br>';

echo number_format($numero, 2 , ',' , '.');

echo'<br>';

echo number_format($numero, 2, ',', '');

echo'<br>';

echo number_format($numero, 2 , '.' , '');



?>