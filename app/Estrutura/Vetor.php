<?php

namespace App\Estrutura;

class Vetor
{
    private $vetor;
    private $flags;

    public function __construct(array $vetor)
    {
        $this->vetor = $vetor;
    }

    public function girarDireita(Int $passo)
    {
        for ($i=sizeOf($this->vetor)-1; $i >= 0; $i--) {
            $n = $i+$passo;
            $this->vetor[$n] = $this->vetor[$i];
        }

        for ($i=$passo-1; $i>=0; $i--) {
            $n = sizeOf($this->vetor)-1;
            $this->vetor[$i] = $this->vetor[$n];
            unset($this->vetor[$n]);
        }
    }

    public function girarEsquerda(Int $passo)
    {
        $size = sizeOf($this->vetor);
        for ($i=0; $i < $passo; $i++) {
            $n = $size+$i;
            $this->vetor[$n] = $this->vetor[$i];
        }
        
        for ($i=$passo-1; $i>=0; $i--) {
            unset($this->vetor[$i]);
        }
    }

    public function girar(Int $passo, String $lado)
    {
        $passo = $passo % sizeOf($this->vetor);
        if ($lado == 'D') {
            $this->girarDireita($passo);
        } elseif ($lado == 'E') {
            $this->girarEsquerda($passo);
        } else {
            echo "\nEntrada inválida";
        }
    }

    public function moveInicio(Int $pos)
    {
        $k = $this->vetor[$pos];

        for ($i=$pos; $i>0;$i--) {
            $this->vetor[$i] = $this->vetor[$i-1];
        }

        $this->vetor[0] = $k;
    }

    public function moveFim(Int $pos)
    {
        $k = $this->vetor[$pos];
        
        for ($i=$pos; $i<sizeOf($this->vetor)-1;$i++) {
            $this->vetor[$i] = $this->vetor[$i+1];
        }
        
        $last = sizeOf($this->vetor)-1;
        $this->vetor[$last] = $k;
    }

    public function separaParesImpares()
    {
        for ($i=0; $i<sizeOf($this->vetor);$i++) {
            if ($this->vetor[$i] %2 == 0) {
                $this->moveInicio($i);
            } else {
                $this->moveFim($i);
            }
        }
    }

    public function ordenaParAscImparDesc()
    {
        $this->separaParesImpares();

        $pares = [];
        $impares = [];

        foreach ($this->vetor as $it) {
            if ($it %2 == 0) {
                $pares[] = (int) $it;
            } else {
                $impares[] = (int) $it;
            }
        }

        $pares = $this->ordenar($pares, "ASC");
        $impares = $this->ordenar($impares, "DESC");

        $this->vetor = [];

        foreach ($pares as $p) {
            $this->vetor[] = $p;
        }

        foreach ($impares as $i) {
            $this->vetor[] = $i;
        }
    }

    public function ordenar(array $array, String $ordem)
    {
        $trocado = true;
        while ($trocado == true) {
            $trocado = false;

            for ($i=0; $i<sizeOf($array)-1; $i++) {
                if ($ordem == 'ASC') {
                    if ($array[$i] > $array[$i+1]) {
                        $k = $array[$i];
                        $array[$i] = $array[$i+1];
                        $array[$i+1] = $k;
                        $trocado = true;
                    }
                } else {
                    if ($array[$i] < $array[$i+1]) {
                        $k = $array[$i];
                        $array[$i] = $array[$i+1];
                        $array[$i+1] = $k;
                        $trocado = true;
                    }
                }
            }
        }
        
        return $array;
    }

    public function getVetor()
    {
        return $this->vetor;
    }
}
