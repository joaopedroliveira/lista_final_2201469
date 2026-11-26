<?php

namespace App;

class Gaveta
{
    private array $itens = [];

    public function __construct(
        private string $identificador,
        private int $capacidade
    ) {
        if ($capacidade <= 0) {
            throw new \InvalidArgumentException(
                "Capacidade invalida."
            );
        }
    }

    public function getIdentificador(): string
    {
        return $this->identificador;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function temEspaco(): bool
    {
        return count($this->itens) < $this->capacidade;
    }

    public function guardar(Item $item): bool
    {
        $codigo = $item->getCodigo();

        if (!$this->temEspaco()) {
            return false;
        }

        if (isset($this->itens[$codigo])) {
            return false;
        }

        $this->itens[$codigo] = $item;

        return true;
    }

    public function buscar(string $codigo): ?Item
    {
        return $this->itens[$codigo] ?? null;
    }

    public function retirar(string $codigo): ?Item
    {
        $item = $this->buscar($codigo);

        if ($item === null) {
            return null;
        }

        unset($this->itens[$codigo]);

        return $item;
    }
}