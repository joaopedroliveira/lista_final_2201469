<?php

namespace App;

class Pocao extends Item implements Consumivel
{
    public function __construct(
        string $codigo,
        string $nome,
        float $peso,
        private int $recuperacao
    ) {
        parent::__construct($codigo, $nome, $peso);

        if ($recuperacao <= 0) {
            throw new \InvalidArgumentException(
                "A recuperação deve ser positiva."
            );
        }
    }

    public function getDescricao(): string
    {
        return $this->getNome() . " - Cura: " . $this->recuperacao;
    }

    public function usar(Aventureiro $aventureiro): bool
    {
        return $aventureiro->recuperarVida($this->recuperacao);
    }
}