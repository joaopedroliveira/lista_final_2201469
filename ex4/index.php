<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Importe aqui os tipos da sua solução com use.
use App\Escritorio;
use App\Documento;
use App\Equipamento;
use App\Papelaria;


// Escreva aqui a demonstração solicitada no enunciado.
$escritorio = new Escritorio();

$escritorio->adicionarArmario("A01");
$escritorio->adicionarArmario("A02");
$escritorio->adicionarArmario("A03");

$armario1 = $escritorio->buscarArmario("A01");
$armario2 = $escritorio->buscarArmario("A02");

$armario1->adicionarGaveta("G01", 2);
$armario1->adicionarGaveta("G02", 1);

$armario2->adicionarGaveta("G01", 2);
$armario2->adicionarGaveta("G02", 2);

$documento = new Documento(
    "D01", "Contrato", "Prestacao de servicos", "Maria"
);

$equipamento = new Equipamento(
    "E01", "Notebook", "SN123", 2500
);

$caneta = new Papelaria(
    "P01", "Caneta", "BIC", 5
);

$caderno = new Papelaria(
    "P02", "Caderno", "Tilibra", 20
);

function mostrarResultado(string $operacao, bool $sucesso): void
{
    echo $operacao . ": ";
    echo $sucesso ? "Sucesso" : "Recusado";
    echo PHP_EOL;
}

mostrarResultado(
    "Guardar documento",
    $escritorio->guardar("A01", "G01", $documento)
);

mostrarResultado(
    "Guardar notebook",
    $escritorio->guardar("A01", "G01", $equipamento)
);

mostrarResultado(
    "Guardar caneta",
    $escritorio->guardar("A01", "G02", $caneta)
);

mostrarResultado(
    "Guardar caderno",
    $escritorio->guardar("A02", "G01", $caderno)
);

mostrarResultado(
    "Codigo duplicado",
    $escritorio->guardar("A02", "G02", $documento)
);

mostrarResultado(
    "Transferir notebook",
    $escritorio->transferir("E01", "A02", "G01")
);

mostrarResultado(
    "Transferir documento para gaveta cheia",
    $escritorio->transferir("D01", "A01", "G02")
);

$local = $escritorio->localizar("D01");

if ($local !== null) {
    echo "Local do documento: " .
        $local['armario']->getIdentificador() . "/" .
        $local['gaveta']->getIdentificador() . PHP_EOL;
}

mostrarResultado(
    "Retirar caderno",
    $escritorio->retirar("P02") !== null
);

$escritorio->auditar();
