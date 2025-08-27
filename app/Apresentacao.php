<?php

namespace App;

require "bootstrap.php";

class Apresentacao
{
    public function run()
    {
        echo "\n\n ## TESTE ##\n";

        echo "\n (1) Exercício 01";
        echo "\n (2) Exercício 02";
        echo "\n (3) Exercício 03";
        echo "\n (4) Exercício 04";
        echo "\n (5) Exercício 05";
        echo "\n (7) Exercício 07";

        echo "\n\n Opção: ";
        $i = trim(fgets(STDIN));

        switch ($i) {
            case 1:
                $ex1 = new Teste\Exercicio01();
                $ex1->run();

                break;
            case 2:
                $ex2 = new Teste\Exercicio02();
                $ex2->run();

                break;
            case 3:
                $ex3 = new Teste\Exercicio03();
                $ex3->run();

                break;
            case 4:
                $ex4 = new Teste\Exercicio04();
                $ex4->run();

                break;
            case 5:
                $ex5 = new Teste\Exercicio05();
                $ex5->run();

                break;
            case 7:
                $ex7 = new Teste\Exercicio07();
                $ex7->run();

                break;
        }
    }
}
