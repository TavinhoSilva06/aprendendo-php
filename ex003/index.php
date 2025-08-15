<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos primitivos em PHP</title>
</head>

<body>
    <h1>Testes de tipos Primitivos</h1>
    <?php 
        // 0x = Hexadecimal
        // 0b = Binário
        // 0 = Octal
        // $num = 010;
        // echo "O valor da variável é $num";

        // $v = "true";
        // var_dump($v); // O var_dump ele mostra todas as características da variável colocada dentro dele, com o tipo, quantidade de informações e seu valor.

        // $num = (int) 3e2; // 3 * 10^2
        // // echo "O valor é $num";
        // var_ dump($num);

        // $num = (float) "950";
        // var_dump($num);

        // $casado = true;
        // var_dump($casado);
        // print "O valor para casado é $casado";

        // $vet = [6, 2.5, "Maria", 3, false];
        // var_dump($vet);

         class Pessoa {
             private string $nome;
         }

         $p = new Pessoa;
         var_dump($p);
    ?>
</body>

</html>