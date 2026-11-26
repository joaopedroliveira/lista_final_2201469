<?php

namespace App;

class Escritorio
{
    private array $armarios = [];

    public function adicionarArmario(string $identificador): bool
    {
        if (isset($this->armarios[$identificador])) {
            return false;
        }

        $this->armarios[$identificador] = new Armario($identificador);

        return true;
    }

    public function buscarArmario(string $identificador): ?Armario
    {
        return $this->armarios[$identificador] ?? null;
    }

    public function localizar(string $codigo): ?array
    {
        foreach ($this->armarios as $armario) {
            foreach ($armario->getGavetas() as $gaveta) {

                $item = $gaveta->buscar($codigo);

                if ($item !== null) {
                    return [
                        'armario' => $armario,
                        'gaveta' => $gaveta,
                        'item' => $item
                    ];
                }
            }
        }

        return null;
    }

    public function guardar(
        string $armarioId,
        string $gavetaId,
        Item $item
    ): bool {
        if ($this->localizar($item->getCodigo()) !== null) {
            return false;
        }

        $armario = $this->buscarArmario($armarioId);

        if ($armario === null) {
            return false;
        }

        $gaveta = $armario->buscarGaveta($gavetaId);

        if ($gaveta === null) {
            return false;
        }

        return $gaveta->guardar($item);
    }

    public function retirar(string $codigo): ?Item
    {
        $local = $this->localizar($codigo);

        if ($local === null) {
            return null;
        }

        return $local['gaveta']->retirar($codigo);
    }

    public function transferir(
        string $codigo,
        string $armarioDestino,
        string $gavetaDestino
    ): bool {
        $origem = $this->localizar($codigo);

        if ($origem === null) {
            return false;
        }

        $armario = $this->buscarArmario($armarioDestino);

        if ($armario === null) {
            return false;
        }

        $destino = $armario->buscarGaveta($gavetaDestino);

        if ($destino === null || !$destino->temEspaco()) {
            return false;
        }

        if ($destino === $origem['gaveta']) {
            return false;
        }

        $item = $origem['gaveta']->retirar($codigo);

        if (!$destino->guardar($item)) {
            $origem['gaveta']->guardar($item);

            return false;
        }

        return true;
    }

    public function auditar(): void
    {
        $total = 0;
        $valorTotal = 0;

        $quantidades = [
            'Documento' => 0,
            'Equipamento' => 0,
            'Papelaria' => 0
        ];

        foreach ($this->armarios as $armario) {

            echo PHP_EOL . "Armario: " .
                $armario->getIdentificador() . PHP_EOL;

            foreach ($armario->getGavetas() as $gaveta) {

                echo "  Gaveta: " .
                    $gaveta->getIdentificador() . PHP_EOL;

                foreach ($gaveta->getItens() as $item) {

                    echo "    Codigo: " . $item->getCodigo() .
                        " | " . $item->getDescricao() .
                        " | " . $item->getDetalhes() .
                        " | Local: " . $armario->getIdentificador() .
                        "/" . $gaveta->getIdentificador() .
                        PHP_EOL;

                    $total++;
                    $quantidades[$item->getTipo()]++;
                    $valorTotal += $item->getValor();
                }
            }
        }

        echo PHP_EOL . "RESUMO DA AUDITORIA" . PHP_EOL;

        echo "Total de itens: " . $total . PHP_EOL;

        foreach ($quantidades as $tipo => $quantidade) {
            echo $tipo . ": " . $quantidade . PHP_EOL;
        }

        echo "Valor total: R$ " .
            number_format($valorTotal, 2, ',', '.') .
            PHP_EOL;
    }
}