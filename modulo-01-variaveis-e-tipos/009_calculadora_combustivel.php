<?php
/**
 * Exercício 009 — Calculadora de Combustível da MT-03
 *
 * @description Calcula custo de viagem baseado em preço do combustível,
 *              distância e consumo médio.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    cálculos compostos, round(), formatação de resultado
 */

$distanciaJalesSP = 585;    // km
$consumoMedio     = 22.5;   // km/l
$precoGasolina    = 6.29;   // R$/litro

// Litros necessários
$litrosNecessarios = $distanciaJalesSP / $consumoMedio;

// Custo total
$custoViagem = $litrosNecessarios * $precoGasolina;

// Arredondando para 2 casas decimais
$litrosNecessarios = round($litrosNecessarios, 2);
$custoViagem       = round($custoViagem, 2);

echo "=== Planejamento de Viagem MT-03 ===\n";
echo "Rota: Jales → São Paulo ({$distanciaJalesSP} km)\n";
echo "Consumo médio: {$consumoMedio} km/l\n";
echo "Preço gasolina: R$ {$precoGasolina}\n";
echo "Litros necessários: {$litrosNecessarios} L\n";
echo "Custo estimado: R$ {$custoViagem}\n";