<?php
/**
 * Exercício 010 — Conversão de Medidas para Pesca
 *
 * @description Converte unidades comuns no contexto de pesca esportiva:
 *              metros ↔ pés, libras ↔ kg.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    operações com float, round, constantes de conversão
 */

$varaMetros    = 2.1;  // Vara Sougayilang
$linhaLibras   = 20;   // Linha de pesca (lb)
$pesoKg        = 3.5;  // Peixe capturado

// Conversões
$varaPes      = round($varaMetros * 3.28084, 2);    // metros → pés
$varaCm       = $varaMetros * 100;                    // metros → cm
$linhaKg      = round($linhaLibras * 0.453592, 2);   // libras → kg
$pesoLibras   = round($pesoKg / 0.453592, 2);        // kg → libras

echo "=== Conversor de Medidas — Pesca ===\n";
echo "Vara: {$varaMetros}m = {$varaPes}ft = {$varaCm}cm\n";
echo "Linha: {$linhaLibras}lb suporta até {$linhaKg}kg\n";
echo "Peixe: {$pesoKg}kg = {$pesoLibras}lb\n";