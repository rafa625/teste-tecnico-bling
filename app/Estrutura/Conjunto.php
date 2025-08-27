<?php

namespace App\Estrutura;

require dirname(__FILE__)."..\..\bootstrap.php";

class Conjunto extends Vetor
{
    private $vetor;

    public function __construct(array $vetor)
    {
        $this->vetor = $vetor;
    }

    public function combinacaoTrioSimples()
    {
        $combinacao = [];

        foreach ($this->vetor as $ka=>$a) {
            foreach ($this->vetor as $kb=>$b) {
                foreach ($this->vetor as $kc=>$c) {
                    if ($ka != $kb && $ka != $kc && $kc != $kb) {
                        $k = implode('', $this->ordenar([$kc,$kb,$ka], 'DESC'));

                        $combinacao[$k] = [$c,$b,$a];
                    }
                }
            }
        }

        return $combinacao;
    }
}
