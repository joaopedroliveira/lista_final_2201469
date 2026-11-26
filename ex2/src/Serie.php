<?php

namespace App;

class Serie extends Producao
{
    private array $episodios = [];

    public function adicionarEpisodio( int $numero, string $titulo, int $duracao): bool 
    {
        if(isset($this->episodios[$numero])) {
            return false;
        }

        $this->episodios[$numero] = new Episodio($numero, $titulo, $duracao);
        return true;
    }

    public function getDuracao(): int
    {
        $total = 0;

        foreach ($this->episodios as $episodio){
            $total += $episodio->getDuracao(); 
        }

        return $total;
    }

    public function getQuantidadeEpisodios(): int
    {
        return count($this->episodios);
    }
}