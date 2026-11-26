<?php

namespace App;

class Equipamento extends Item
{
    public function __construct(
        string $codigo,
        string $descricao,
        private string $numeroSerie,
        private float $valorPatrimonial
    ) {
        parent::__construct($codigo, $descricao);

        if ($valorPatrimonial < 0) {
            throw new \InvalidArgumentException(
                "Valor patrimonial invalido."
            );
        }
    }

    public function getDetalhes(): string
    {
        return "Numero de serie: " . $this->numeroSerie .
            " | Valor: R$ " .
            number_format($this->valorPatrimonial, 2, ',', '.');
    }

    public function getValor(): float
    {
        return $this->valorPatrimonial;
    }

    public function getTipo(): string
    {
        return "Equipamento";
    }
}