<?php

namespace App;

class Documento extends Item
{
    public function __construct(
        string $codigo,
        string $descricao,
        private string $assunto,
        private string $responsavel
    ) {
        parent::__construct($codigo, $descricao);
    }

    public function getDetalhes(): string
    {
        return "Assunto: " . $this->assunto .
            " | Responsavel: " . $this->responsavel;
    }

    public function getValor(): float
    {
        return 0.0;
    }

    public function getTipo(): string
    {
        return "Documento";
    }
}