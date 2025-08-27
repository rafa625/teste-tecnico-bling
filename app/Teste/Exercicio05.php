<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio05
{
    public function run()
    {
        echo "\n\n EXERCÍCIO 05 - BUSCA DE SUBSTRING\n\n";

        echo "\n Insira o texto principal: ";
        $entrada = trim(fgets(STDIN));

        
        $texto = new \App\Estrutura\Texto($entrada);

        echo "\n Insira o subtexto para pesquisa: ";
        $pesquisa = trim(fgets(STDIN));

        $resultado = $texto->buscaSubTexto($pesquisa);

        echo "\n RESULTADO: '{$pesquisa}' foi encontrado {$resultado} veze(s)\n\n";
        
        echo "\n\n";
    }
}
