<?php

namespace App\Datas;

class IntervaloDatas
{
    private $numDiasMes = [31,28,31,30,31,30,31,31,30,31,30,31];
    private $inicio;
    private $fim;

    public function setInicio(String $inicio)
    {
        $this->inicio = $inicio;
    }

    public function setFim(String $fim)
    {
        $this->fim = $fim;
    }

    public function getDiasMes(Int $mes, Int $ano)
    {
        if ($mes == 2 && $this->verificaBixesto($ano)) {
            return 29;
        } else {
            return $this->numDiasMes[$mes-1];
        }
    }

    public function verificaBixesto(Int $ano)
    {
        if ($ano % 4 !== 0) {
            return false;
        }

        if ($ano % 100 == 0) {
            if ($ano % 400 == 0) {
                return true;
            }

            return false;
        } else {
            return true;
        }
    }

    public function contaDias()
    {
        $anoI = (int) explode('/', $this->inicio)[2];
        $mesI = (int) explode('/', $this->inicio)[1];
        $diaI = (int) explode('/', $this->inicio)[0];

        $anoF = (int) explode('/', $this->fim)[2];
        $mesF = (int) explode('/', $this->fim)[1];
        $diaF = (int) explode('/', $this->fim)[0];

        $contador = 0;

        while ($anoI <= $anoF) {
            $stopMes = $anoI == $anoF ? $mesF : 12;

            while ($mesI <= $stopMes) {
                if ($mesI == $mesF && $anoI == $anoF) {
                    $stopDia = $diaF;
                } else {
                    $stopDia = $this->getDiasMes($mesI, $anoI);
                }
                
                while ($diaI < $stopDia) {
                    $contador++;
                    $diaI++;
                }

                $diaI = 1;


                $mesI++;
            }

            $mesI = 1;

            $anoI++;
        }

        return $contador;
    }
}
