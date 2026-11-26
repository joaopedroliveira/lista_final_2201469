<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Aventureiro;
use App\Pocao;
use App\Arma;
use App\Reliquia;

// Escreva aqui a demonstração solicitada no enunciado.
$aventureiro = new Aventureiro("Arthur", 60, 100, 10);

$mochila = $aventureiro->getMochila();

$pocao = new Pocao("P01", "Pocao de cura", 2, 50);
$arma = new Arma("A01", "Espada", 5, 30);
$reliquia = new Reliquia("R01", "Amuleto", 3, "Protecao");
$armaPesada = new Arma("A02", "Machado", 8, 60);
$pocaoExtra = new Pocao("P02", "Pocao extra", 2, 20);

function mostrarResultado(string $operacao, bool $sucesso): void
{
    echo $operacao . ": ";
    echo $sucesso ? "Sucesso" : "Recusado";
    echo PHP_EOL;
}

mostrarResultado("Adicionar pocao", $mochila->adicionar($pocao));
mostrarResultado("Adicionar arma", $mochila->adicionar($arma));
mostrarResultado("Adicionar reliquia", $mochila->adicionar($reliquia));

mostrarResultado("Item duplicado", $mochila->adicionar($pocao));
mostrarResultado("Excesso de peso", $mochila->adicionar($armaPesada));

echo PHP_EOL . "MOCHILA INICIAL" . PHP_EOL;
$mochila->exibir();

echo "Vida inicial: " . $aventureiro->getVidaAtual() . PHP_EOL;

mostrarResultado("Usar arma", $aventureiro->usarItem("A01"));
mostrarResultado("Usar reliquia", $aventureiro->usarItem("R01"));
mostrarResultado("Usar pocao", $aventureiro->usarItem("P01"));

echo "Vida atual: " . $aventureiro->getVidaAtual() . PHP_EOL;

mostrarResultado("Adicionar pocao extra", $mochila->adicionar($pocaoExtra));
mostrarResultado("Usar com vida cheia", $aventureiro->usarItem("P02"));

mostrarResultado("Descartar reliquia", $mochila->descartar("R01"));

echo PHP_EOL . "MOCHILA FINAL" . PHP_EOL;
$mochila->exibir();