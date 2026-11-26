<?php

namespace App;

class Aventureiro
{
    private Mochila $mochila;

    public function __construct(
        private string $nome,
        private int $vidaAtual,
        private int $vidaMaxima,
        float $limitePeso
    ) {
        if ($vidaMaxima <= 0 ||
            $vidaAtual < 0 ||
            $vidaAtual > $vidaMaxima) {
            throw new \InvalidArgumentException(
                "Vida invalida."
            );
        }

        $this->mochila = new Mochila($limitePeso);
    }

    public function getMochila(): Mochila
    {
        return $this->mochila;
    }

    public function getVidaAtual(): int
    {
        return $this->vidaAtual;
    }

    public function recuperarVida(int $quantidade): bool
    {
        if ($quantidade <= 0 ||
            $this->vidaAtual == $this->vidaMaxima) {
            return false;
        }

        $this->vidaAtual = min(
            $this->vidaAtual + $quantidade,
            $this->vidaMaxima
        );

        return true;
    }

    public function usarItem(string $codigo): bool
    {
        $item = $this->mochila->buscar($codigo);

        if (!($item instanceof Consumivel)) {
            return false;
        }

        if (!$item->usar($this)) {
            return false;
        }

        $this->mochila->descartar($codigo);

        return true;
    }
}