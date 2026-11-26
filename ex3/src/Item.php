<?php

namespace App;

abstract class Item
{
    public function __construct(
        private string $codigo,
        private string $nome,
        private float $peso
    ) {
        if ($peso <= 0) {
            throw new \InvalidArgumentException(
                "O peso deve ser positivo."
            );
        }
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    abstract public function getDescricao(): string;
}