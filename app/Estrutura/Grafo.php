<?php

namespace App\Estrutura;

class Grafo
{
    private $pontos;
    private $matriz;
    private $caminhos = [];

    public function __construct(array $pontos, array $matriz)
    {
        $this->pontos = $pontos;
        $this->matriz = $matriz;
    }

    public function getAdjacentes(Int $key)
    {
        $adjacentes = [];

        foreach ($this->matriz[$key] as $k=>$p) {
            if ($p > 0) {
                $adjacentes[] = $k;
            }
        }

        return $adjacentes;
    }

    public function searchArray($item, array $array)
    {
        foreach ($array as $v) {
            if ($item == $v) {
                return true;
            }
        }

        return false;
    }

    public function walk(Int $p1, Int $p2, array $rota)
    {
        array_push($rota, $p1);
        if ($p1 != $p2) {
            $ad = $this->getAdjacentes($p1);

            if (sizeOf($rota) > 10) {
                die();
            }

            foreach ($ad as $opt) {
                if (array_search($opt, $rota) === false) {
                    $in = implode(",", $rota);
                    $this->walk($opt, $p2, $rota);
                }
            }
        } else {
            foreach ($rota as $p) {
                $r[] = $this->pontos[$p];
            }
            $this->caminhos[] = implode(',', $r);
        }
    }


    public function getCaminhos()
    {
        return $this->caminhos;
    }
}
