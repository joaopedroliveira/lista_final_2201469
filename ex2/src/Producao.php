<?php

namespace App;

abstract class Producao
{
    public function __construct(
        private string $titulo,
        private int $classificacao
    ) {}

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getClassificacao(): int
    {
        return $this->classificacao;
    }

    abstract public function getDuracao(): int;
}