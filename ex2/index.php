<?php


require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.

// Escreva aqui a demonstração solicitada no enunciado.
use App\Filme;
use App\Serie;
use App\Maratona;

$filme = new Filme('Interestelar', 12, 169);
$serie = new Serie("Stranger Things", 16);

$serie->adicionarEpisodio(1, "Episódio 1", 45);
$serie->adicionarEpisodio(2, "Episódio 2", 50);
$serie->adicionarEpisodio(3, "Episódio 3", 55);

$filmeAdulto = new Filme("Filme adulto", 18, 90);
$filmeLongo = new Filme("Filme longo", 12, 200);
$serieVazia = new Serie("Serie vazia", 12);

$maratona = new Maratona("Maratona Geek", 16, 360);

function mostrarResultado(string $operacao, bool $sucesso): void
{
    echo $operacao . ": ";
    echo $sucesso ? "Sucesso" : "Recusado";
    echo PHP_EOL;
}

$maratona->exibirProgramacao();

mostrarResultado("Retirar filme", $maratona->retirar($filme));

$maratona->exibirProgramacao();