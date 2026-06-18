<?php

class CalculadoraFinanceira
{
    private float $valorCompra;
    private int $parcelas;
    private float $taxaJuros;

    public function __construct($valorCompra, $parcelas, $taxaJuros)
    {
        $this->valorCompra = $valorCompra;
        $this->parcelas = $parcelas;
        $this->taxaJuros = $taxaJuros / 100;
    }

    public function calcularTotalComJuros()
    {
        return $this->valorCompra * pow((1 + $this->taxaJuros), $this->parcelas);
    }

    public function calcularValorParcela()
    {
        return $this->calcularTotalComJuros() / $this->parcelas;
    }

    public function calcularJurosPagos()
    {
        return $this->calcularTotalComJuros() - $this->valorCompra;
    }

    public function exibirDetalhes()
    {
        return "
        <ul>
            <li>Valor da Compra: R$ " . number_format($this->valorCompra, 2, ',', '.') . "</li>
            <li>Número de Parcelas: {$this->parcelas}</li>
            <li>Taxa de Juros: " . number_format($this->taxaJuros * 100, 2, ',', '.') . "% ao mês</li>
            <li>Valor de Cada Parcela: R$ " . number_format($this->calcularValorParcela(), 2, ',', '.') . "</li>
            <li>Total a Pagar: R$ " . number_format($this->calcularTotalComJuros(), 2, ',', '.') . "</li>
            <li><strong>Juros Pagos: R$ " . number_format($this->calcularJurosPagos(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>