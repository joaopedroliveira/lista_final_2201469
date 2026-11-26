<?php

namespace App;

class Reliquia extends Item
{
    public function __construct(
        string $codigo,
        string $nome,
        float $peso,
        private string $efeito
    ) {
        parent::__construct($codigo, $nome, $peso);
    }

    public function getDescricao(): string
    {
        return $this->getNome() . " - Efeito: " . $this->efeito;
    }
}