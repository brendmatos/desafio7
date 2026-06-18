<?php

class ConversorMoeda
{
    private float $valorReais;
    private string $moedaDestino;
    private float $cotacao;

    public function __construct($valorReais, $moedaDestino, $cotacao)
    {
        $this->valorReais = $valorReais;
        $this->moedaDestino = $moedaDestino;
        $this->cotacao = $cotacao;
    }

    public function converter()
    {
        return $this->valorReais / $this->cotacao;
    }

    public function obterSimbolo()
    {
        switch ($this->moedaDestino) {
            case "USD":
                return "US$";

            case "EUR":
                return "€";

            default:
                return "";
        }
    }

    public function obterNomeMoeda()
    {
        switch ($this->moedaDestino) {
            case "USD":
                return "Dólar Americano";

            case "EUR":
                return "Euro";

            default:
                return "Moeda não identificada";
        }
    }

    public function exibirDetalhes()
    {
        return "
        <ul>
            <li>Valor em Reais: R$ " . number_format($this->valorReais, 2, ',', '.') . "</li>
            <li>Moeda de Destino: {$this->obterNomeMoeda()}</li>
            <li>Cotação Informada: R$ " . number_format($this->cotacao, 2, ',', '.') . "</li>
            <li><strong>Valor Convertido: {$this->obterSimbolo()} " . number_format($this->converter(), 2, '.', ',') . "</strong></li>
        </ul>
        ";
    }
}

?>