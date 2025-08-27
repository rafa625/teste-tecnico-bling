<?php

namespace App\Estrutura;

class Texto
{
    private $content;


    public function __construct(String $txt)
    {
        $this->content = $txt;
    }

    public function buscaSubTexto(String $subtxt)
    {
        $contador = 0;
        $pesquisa = "";
        
        for ($i=0; $i<strlen($this->content); $i++) {
            if (strlen($pesquisa) >= strlen($subtxt)) {
                for ($x = 0; $x < strlen($subtxt)-1; $x++) {
                    $pesquisa[$x] = $pesquisa[$x+1];
                }

                $last = strlen($pesquisa)-1;
                $pesquisa[$last] = $this->content[$i];
            } else {
                $pesquisa = $pesquisa.$this->content[$i];
            }
            
            if ($pesquisa == $subtxt) {
                $contador++;
            }
        }

        return $contador;
    }
}
