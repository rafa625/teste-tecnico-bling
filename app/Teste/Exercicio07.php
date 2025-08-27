<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio07
{
    public function run()
    {
        echo "\n\n EXERCÍCIO 07 - CAMINHOS NO GRAFO\n\n";

        echo "\n Quantos pontos possuí seu mapa? ";
        $tamanho = trim(fgets(STDIN));

        echo "\n";
        $pontos = [];

        for ($i=0; $i<$tamanho; $i++) {
            $p = $i+1;

            echo " Digite o nome do ponto {$p}: ";
            $n = trim(fgets(STDIN));

            $pontos[] = $n;
        }

        echo "\nListe as arestas separado por vírgulas (ex: 0,7,0,5,0,0,0)\n";
   

        // 0,7,0,5,0,0,0
        // 7,0,8,9,7,0,0
        // 0,8,0,0,5,0,0
        // 5,9,0,0,15,6,0
        // 0,7,5,15,0,8,9
        // 0,0,0,6,8,0,11
        // 0,0,0,0,9,11,0

        foreach ($pontos as $i) {
            echo " Informe as arestas de {$i}: ";
            $d = explode(",", trim(fgets(STDIN)));
            $matriz[] = $d;
        }
        
        $grafo = new \App\Estrutura\Grafo($pontos, $matriz);

        echo "\n Qual o ponto de saída? ";
        $saida = array_search(trim(fgets(STDIN)), $pontos);

        echo "\n Qual o ponto final? ";
        $final = array_search(trim(fgets(STDIN)), $pontos);
        
        $grafo->walk($saida, $final, []);
        $resultado = $grafo->getCaminhos();

        echo "\n CAMINHOS:\n";
        foreach ($resultado as $line) {
            echo "\n {$line}";
        }

        echo "\n\n";
    }
}
