<?php

class Carro
{
    private string $modelo;
    private string $combustivel;
    private float $tanque;
    private float $consumo;
    private int $kmRodados;

    public function __construct($modelo, $combustivel, $tanque, $consumo, $kmRodados)
    {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanque = $tanque;
        $this->consumo = $consumo;
        $this->kmRodados = $kmRodados;
    }

    public function calcularAutonomia()
    {
        return $this->tanque * $this->consumo;
    }

    public function obterPrecoCombustivel()
    {
        if ($this->combustivel == "gasolina") {
            return 6.29;
        }

        return 4.29;
    }

    public function calcularCustoPorKm()
    {
        return $this->obterPrecoCombustivel() / $this->consumo;
    }

    public function verificarRevisao()
    {
        if ($this->kmRodados >= 10000) {
            return "Hora de fazer a revisão";
        }

        return "Revisão em dia";
    }

    public function exibirDetalhes()
    {
        return "
        <ul>
            <li>Modelo: {$this->modelo}</li>
            <li>Combustível: " . ucfirst($this->combustivel) . "</li>
            <li>Tanque: {$this->tanque} litros</li>
            <li>Consumo: {$this->consumo} km/l</li>
            <li>Quilometragem: {$this->kmRodados} km</li>
            <li>Autonomia: " . number_format($this->calcularAutonomia(), 2, ',', '.') . " km</li>
            <li>Custo por km: R$ " . number_format($this->calcularCustoPorKm(), 2, ',', '.') . "</li>
            <li><strong>{$this->verificarRevisao()}</strong></li>
        </ul>
        ";
    }
}

?>