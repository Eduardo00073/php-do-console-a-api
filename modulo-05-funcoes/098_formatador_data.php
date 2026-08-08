<?php
/**
 * Exercício 098 — Formatador de Datas
 *
 * @description Funções auxiliares para formatar datas no padrão brasileiro.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    date(), strtotime(), formatação
 */

function dataBR($dataISO = null) {
    $timestamp = $dataISO ? strtotime($dataISO) : time();
    return date("d/m/Y", $timestamp);
}

function dataExtenso($dataISO = null) {
    $timestamp = $dataISO ? strtotime($dataISO) : time();
    $meses = ["Janeiro","Fevereiro","Março","Abril","Maio","Junho",
              "Julho","Agosto","Setembro","Outubro","Novembro","Dezembro"];
    $dia = date("d", $timestamp);
    $mes = $meses[(int)date("m", $timestamp) - 1];
    $ano = date("Y", $timestamp);
    return "{$dia} de {$mes} de {$ano}";
}

echo "=== Formatador de Datas ===\n";
echo "Hoje (BR): " . dataBR() . "\n";
echo "Hoje (extenso): " . dataExtenso() . "\n";
echo "Data específica: " . dataBR("2026-12-25") . "\n";
echo "Data específica: " . dataExtenso("2026-12-25") . "\n";