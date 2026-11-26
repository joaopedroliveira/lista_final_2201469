<?php

namespace App;

class Papelaria extends Item
{
    public function __construct(
        string $codigo,
        string $descricao,
        private string $marca,
        private float $valorUnitario
    ) {
        parent::__construct($codigo, $descricao);

        if ($valorUnitario < 0) {
            throw new \InvalidArgumentException(
                "Valor unitario invalido."
            );
        }
    }

    public function getDetalhes(): string
    {
        return "Marca: " . $this->marca .
            " | Valor: R$ " .
            number_format($this->valorUnitario, 2, ',', '.');
    }

    public function getValor(): float
    {
        return $this->valorUnitario;
    }

    public function getTipo(): string
    {
        return "Papelaria";
    }
}