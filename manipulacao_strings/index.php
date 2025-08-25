<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=[device-width], initial-scale=1.0">
    <title>Manipulação de Strings</title>
</head>

<body>
    <?php 
        // $nome = 'Gustavo';
        // // $sobrenome = "Guanabara";
        // $sobrenome = "Guanabara \u{1F596}";
        // //  echo "$nome$sobrenome \u{1F596}";
        // // echo '$nome$sobrenome \u{1F596}';
        //  echo "$nome $sobrenome"

        
        // const CANAL = "curso em vídeo \u{1F499}";
        // echo "Eu adoro o " . CANAL;

        
        // echo "Estamos no ano de " .  date('Y');

        
        // $nom = "Rodrigo";
        // $snom = "Nogueira";
        // echo "$nom \"Minotauro\" $snom";
        //              |
        //      Sequência de escape    
        
        
        // $nome = 10;
        // $sobrenome = "Guanabara \u{1F44B}";
        // $apelido = "Gafanhoto";
        //  print "$nome \"$apelido\" $sobrenome";
        // echo '$nome \'$apelido\' $sobrenome';

        $canal = "Curso em vídeo";
        $ano = date('Y');
        echo <<< TESTE
            Ola galera do $canal!
                    Tudo bem com vocês?
                Como está sendo este ano de $ano?
            Abraços! \u{1F596}
        TESTE;
    ?>
</body>

</html>