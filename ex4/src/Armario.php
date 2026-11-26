<?php

namespace App;

class Armario
{
    private array $gavetas = [];
    public function __construct(
        private string $identificador
    ){}

    public function getIdentificador(): string
    {
        return $this->identificador;
    }

    public function adicionarGaveta(
        string $identificador,
        int $capacidade
    ): bool {
        $this->gavetas[$identificador] = new Gaveta($identificador, $capacidade);
        return true;
    }

    public function buscarGaveta(string $identificador):? Gaveta 
    {
        return $this->gavetas[$identificador] ?? null;
    }

    public function getGavetas(): array
    {
        return $this->gavetas;
    }
}