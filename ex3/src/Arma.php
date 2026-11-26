<?php

namespace App;

class Arma extends Item
{
    public function __construct(
        string $codigo,
        string $nome,
        float $peso,
        private int $ataque
    ) {
        parent::__construct($codigo, $nome, $peso);

        if ($ataque <= 0) {
            throw new \InvalidArgumentException(
                "O ataque deve ser positivo."
            );
        }
    }

    public function getDescricao(): string
    {
        return $this->getNome() . " - Ataque: " . $this->ataque;
    }
}