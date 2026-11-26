<?php 

namespace App;

class Filme extends Producao
{
    public function __construct(
        $titulo,
        $classificacao,
        private int $duracao
    ) {
        parent::__construct($titulo, $classificacao);
    }

    public function getDuracao(): int 
    {
        return $this->duracao;
    }
}