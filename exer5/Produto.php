<?php

class Produto
{
    private string $nome;
    private int $estoque;
    private float $valorUnitario;

    public function __construct($nome, $estoque, $valorUnitario)
    {
        $this->nome = $nome;
        $this->estoque = $estoque;
        $this->valorUnitario = $valorUnitario;
    }

    public function entradaEstoque($quantidade)
    {
        $this->estoque += $quantidade;
    }

    public function saidaEstoque($quantidade)
    {
        if ($quantidade <= $this->estoque) {
            $this->estoque -= $quantidade;
        }
    }

    public function calcularValorTotal()
    {
        return $this->estoque * $this->valorUnitario;
    }

    public function exibirDetalhes()
    {
        return "
        <ul>
            <li>Produto: {$this->nome}</li>
            <li>Quantidade em Estoque: {$this->estoque}</li>
            <li>Valor Unitário: R$ " . number_format($this->valorUnitario, 2, ',', '.') . "</li>
            <li><strong>Valor Total em Estoque: R$ " . number_format($this->calcularValorTotal(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>