<?php
/**
 * Exercício 183 — Interfaces e Contratos de Código (implements)
 *
 * @description Define a assinatura de métodos que as classes devem implementar.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    interface, implements, contrato de métodos
 */

interface Sensor {
    public function lerValor(): float;
    public function getUnidade(): string;
}

class SensorTemperatura implements Sensor {
    public function lerValor(): float { return 27.4; }
    public function getUnidade(): string { return "°C"; }
}

class SensorDistancia implements Sensor {
    public function lerValor(): float { return 15.2; }
    public function getUnidade(): string { return "cm"; }
}

echo "=== Leituras de Sensores ===\n";
$sensores = [new SensorTemperatura(), new SensorDistancia()];
foreach ($sensores as $s) {
    echo "Leitura: " . $s->lerValor() . " " . $s->getUnidade() . "\n";
}