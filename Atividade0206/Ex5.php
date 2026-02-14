<?php
$f =1;
$x=6;
while($x > 1){
echo $f ,' * ', ($x-1) , ' ';
$f = $f *($x-1);
echo ' = ', $f , '; ';
$x--;
}
echo 'O valor fatorial de 5 é : ' , $f;

?>