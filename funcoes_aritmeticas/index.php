<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções Aritméticas</title>
</head>

<body>
    <?php 
    $r = abs(-2000);
    echo("A resposta absoluta é: $r");

    $rr = base_convert(254, 10, 8);
    echo(" A resposta é: $rr");

    // ceil() = arredonda para cima um número com virgula.
    // floor() = arredonda para baixo.
    // round() = arredonda para cima se a primeira casa depois da virgula passar de 5, se não é para baixo.
    // hypot() = calcula o tamanho da hipotenusa.
    // sin(), cos(), tan() = calcula seno, cosseno e tangente.

    $divisão = intdiv(5, 2);
    echo(" A resposta é: $divisão");

    $comparar = max(5, 2, 7, 5, 1, 9);
    echo(" O valor é: $divisão");

    $valordepi = pi();
    echo(" O valor de pi é: $valordepi");

    $potencia = pow(5, 2);
    echo(" Restultado da potência: $potencia");

    $raizq = sqrt(81);
    echo(" A raiz quadarada é: $raizq");
    
    ?>
</body>

</html>