<?php
namespace App\Teste;

require dirname(__FILE__)."\..\bootstrap.php";


class Exercicio01
{
    private $vetor;

    public function run()
    {
        echo "\n\n EXERCÍCIO 01 - ROTAÇÃO DE ARRAYS\n";
        echo "\n Digite o array separado por vírgula (ex: a,b,c,d,e): ";
        
        $vetor = explode(',', trim(fgets(STDIN)));

        $this->vetor = new \App\Estrutura\Vetor($vetor);

        echo "\n Para qual lado deseja rotacionar? (E/D): ";
        $lado = trim(fgets(STDIN));

        echo "\n Quantas posições deve mover? : ";
        $passo = (int) trim(fgets(STDIN));

        $this->vetor->girar($passo, $lado);
        
        $resultado = implode(",", $this->vetor->getVetor());
        echo "\n RESULTADO: {$resultado}\n\n";
    }
}
