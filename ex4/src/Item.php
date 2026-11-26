<?php

namespace App;

abstract class Item
{
    public function __construct(
        private string $codigo,
        private string $descricao
    ) {}

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    abstract public function getDetalhes(): string;

    abstract public function getValor(): float;

    abstract public function getTipo(): string;
}