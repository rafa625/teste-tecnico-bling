<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio04
{
    public function run()
    {
        echo "\n\n EXERCÍCIO 04 - COMBINAÇÃO DE TRIO SIMPLES SEM REPETIÇÃO\n\n";

        $vetor = [];
        for ($i=0; $i<6; $i++) {
            $medida = $i+1;
            echo " Digite a medida {$medida}: ";
            $vetor[] = (int) trim(fgets(STDIN));
        }

        $conjunto = new \App\Estrutura\Conjunto($vetor);
        
        $reusultado = $conjunto->combinacaoTrioSimples();

        echo "\n Combinações:\n\n";

        foreach ($reusultado as $it) {
            echo "   ".$it[0]." ".$it[1]." ".$it[2]."\n";
        }

        echo "\n\n";
    }
}
