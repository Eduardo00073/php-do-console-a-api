<?php
declare(strict_types=1);

/**
 * Exercício 189 — Tipagem Estrita e Type Hinting (PHP 8)
 *
 * @description Enforça tipos estritos em parâmetros e retornos de métodos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    strict_types=1, type hinting, segurança de tipo
 */

class CalculadoraNotas {
    public function calcularMedia(float $n1, float $n2): float {
        return ($n1 + $n2) / 2.0;
    }
}

$calc = new CalculadoraNotas();
echo "Média Estrita: " . $calc->calcularMedia(8.5, 9.5) . "\n";