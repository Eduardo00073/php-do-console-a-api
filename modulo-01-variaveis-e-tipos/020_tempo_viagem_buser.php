<?php
/**
 * Exercício 020 — Tempo de Viagem (Buser: Jales → São Paulo)
 *
 * @description Calcula tempo, chegada prevista e custo por hora de viagem.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    date(), operações compostas, formatação mista
 */

$distanciaKm     = 585;
$velocidadeMedia = 80;   // km/h
$precoPassagem   = 89.90;

$tempoTotalHoras = $distanciaKm / $velocidadeMedia;
$horas           = floor($tempoTotalHoras);
$minutos         = round(($tempoTotalHoras - $horas) * 60);

$custoPorHora = round($precoPassagem / $tempoTotalHoras, 2);

// Hora prevista de chegada (simulando saída às 22h)
$horaSaida    = 22;
$horaChegada  = ($horaSaida + $horas) % 24;
$minChegada   = str_pad($minutos, 2, "0", STR_PAD_LEFT);

echo "=== Viagem Buser — Jales → São Paulo ===\n";
echo "Distância: {$distanciaKm} km\n";
echo "Velocidade média: {$velocidadeMedia} km/h\n";
echo "Tempo estimado: {$horas}h {$minutos}min\n";
echo "Passagem: R$ " . number_format($precoPassagem, 2, ',', '.') . "\n";
echo "Custo por hora: R$ " . number_format($custoPorHora, 2, ',', '.') . "\n";
echo "Saída: {$horaSaida}:00 | Chegada prevista: {$horaChegada}:{$minChegada}\n";