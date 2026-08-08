<?php
/**
 * Exercício 182 — Membros Estáticos (static e ::)
 *
 * @description Métodos e propriedades pertencentes à classe e não às instâncias.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    static, self::, métodos utilitários
 */

class CalculadoraPesca {
    public static float $fatorLbsKg = 0.453592;

    public static function lbsParaKg(float $lbs): float {
        return round($lbs * self::$fatorLbsKg, 2);
    }
}

echo "=== Conversões Estáticas ===\n";
echo "Linha 20 lbs = " . CalculadoraPesca::lbsParaKg(20) . " kg\n";
echo "Linha 50 lbs = " . CalculadoraPesca::lbsParaKg(50) . " kg\n";