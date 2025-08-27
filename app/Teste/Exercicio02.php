<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio02
{
    private $vetor;

    public function run()
    {
        echo "\n\n EXERCÍCIO 02 - ORDENAÇÃO POR GRUPO\n";
        echo "\n Digite o array separado por vírgula (ex: a,0,1,d,33,K...): ";
        
        $vetor = explode(',', trim(fgets(STDIN)));

        $this->vetor = new \App\Estrutura\Vetor($vetor);
        $this->vetor->ordenaParAscImparDesc();
        
        $resultado = implode(",", $this->vetor->getVetor());
        echo "\n RESULTADO: {$resultado}\n\n";
    }
}
