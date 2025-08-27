<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio03
{
    public function run()
    {
        echo "\n\n EXERCÍCIO 03 - INTERVALO ENTRE DATAS\n";
        
        echo "\n Data inicial (dd/mm/aaaa): ";
        $dataIni = trim(fgets(STDIN));

        echo "\n Data final (dd/mm/aaaa): ";
        $dataFim = trim(fgets(STDIN));

        $intervaloData = new \App\Datas\IntervaloDatas;
        $intervaloData->setInicio($dataIni);
        $intervaloData->setFim($dataFim);

        $resultado = $intervaloData->contaDias();
        echo "\n RESULTADO: {$resultado} dias\n\n";
    }
}
