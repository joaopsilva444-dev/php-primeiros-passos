<?php
    //Comentario linha

    $nome = "João";
    $sobrenome = "Pedro Miguel";
    $nomecompleto = "$nome $sobrenome";
    define('MAX', 10);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olá Mundo</title>
</head>
<body>
    <h1>Olá Mundo! Tudo bem <?php echo $nomecompleto ?></h1>
</body>
</html>