<?php

namespace App;

class Episodio
{
    public function __construct(
        private int $numero,
        private string $titulo,
        private int $duracao
    ){}

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDuracao(): int
    {
        return $this->duracao;
    }
}