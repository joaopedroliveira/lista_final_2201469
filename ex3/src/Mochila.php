<?php

namespace App;

class Mochila
{
    private array $itens = [];

    public function __construct(
        private float $limitePeso
    ) {
        if ($limitePeso <= 0) {
            throw new \InvalidArgumentException(
                "Limite de peso invalido."
            );
        }
    }

    public function getPesoTotal(): float
    {
        $total = 0;

        foreach ($this->itens as $item) {
            $total += $item->getPeso();
        }

        return $total;
    }

    public function getEspacoRestante(): float
    {
        return $this->limitePeso - $this->getPesoTotal();
    }

    public function adicionar(Item $item): bool
    {
        $codigo = $item->getCodigo();

        if (isset($this->itens[$codigo])) {
            return false;
        }

        if ($item->getPeso() > $this->getEspacoRestante()) {
            return false;
        }

        $this->itens[$codigo] = $item;

        return true;
    }

    public function buscar(string $codigo): ?Item
    {
        return $this->itens[$codigo] ?? null;
    }

    public function descartar(string $codigo): bool
    {
        if (!isset($this->itens[$codigo])) {
            return false;
        }

        unset($this->itens[$codigo]);

        return true;
    }

    public function exibir(): void
    {
        foreach ($this->itens as $item) {
            echo $item->getDescricao() . PHP_EOL;
        }

        echo "Peso total: " . $this->getPesoTotal() . PHP_EOL;
        echo "Espaco restante: " . $this->getEspacoRestante() . PHP_EOL;
    }
}