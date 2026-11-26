<?php

namespace App;

class Maratona
{
    private array $producoes = [];

    public function __construct(
        private string $nome,
        private int $idadeMinima,
        private int $limiteMinutos
    ) {}

    public function getDuracaoTotal(): int
    {
        $total = 0;

        foreach ($this->producoes as $producao) {
            $total += $producao->getDuracao();
        }

        return $total;
    }

    public function getMinutosRestantes(): int
    {
        return $this->limiteMinutos - $this->getDuracaoTotal();
    }

    public function adicionar(Producao $producao): bool
    {
        if ($producao->getClassificacao() > $this->idadeMinima) {
            return false;
        }

        if ($producao->getDuracao() <= 0) {
            return false;
        }

        if ($producao->getDuracao() > $this->getMinutosRestantes()) {
            return false;
        }

        $this->producoes[] = $producao;

        return true;
    }

    public function retirar(Producao $producao): bool
    {
        foreach ($this->producoes as $indice => $item) {
            if ($item === $producao) {
                unset($this->producoes[$indice]);

                return true;
            }
        }

        return false;
    }

    public function exibirProgramacao(): void
    {
        echo PHP_EOL . $this->nome . PHP_EOL;

        foreach ($this->producoes as $producao) {
            echo $producao->getTitulo() . " - ";
            echo $producao->getDuracao() . " minutos" . PHP_EOL;
        }

        echo "Total: " . $this->getDuracaoTotal() . PHP_EOL;
        echo "Restante: " . $this->getMinutosRestantes() . PHP_EOL;
    }
}