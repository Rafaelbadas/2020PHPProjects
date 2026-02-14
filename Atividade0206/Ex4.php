<?php
for($x=256; $x>=2; $x/=2){
    echo $x, ' - ';
    if($x ==4){
    echo '2';
    break;
    }
}

?>