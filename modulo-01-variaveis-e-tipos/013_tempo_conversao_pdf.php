<?php
/**
 * Exercício 013 — Tempo de Conversão de PDFs
 *
 * @description Estima o tempo de processamento de um script Python que
 *              converte arquivos Word para PDF em lote.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    divisão, formatação de tempo, ceil()
 */

$totalArquivosWord  = 120;
$tempoPorArquivoSeg = 3.5; // segundos por arquivo

$tempoTotalSeg = $totalArquivosWord * $tempoPorArquivoSeg;
$tempoTotalMin = $tempoTotalSeg / 60;

$minutos  = floor($tempoTotalMin);
$segundos = round(($tempoTotalMin - $minutos) * 60);

echo "=== Script de Conversão PDF ===\n";
echo "Arquivos a processar: {$totalArquivosWord}\n";
echo "Tempo por arquivo: {$tempoPorArquivoSeg}s\n";
echo "Tempo total: {$tempoTotalSeg}s\n";
echo "Formatado: {$minutos}min {$segundos}s\n";