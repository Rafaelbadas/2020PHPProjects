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
$peso = 63;
$altura = 1.62;
$imc = $peso/($altura*$altura);

?>

<p> Seu Imc
    <?php echo number_format($imc, 3); ?>
</p>



</body>
</html>