<?php
/**
 * Exercício 027 — Match Expression para Descontos
 *
 * @description Usa match (PHP 8+) como alternativa elegante ao switch.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    match, comparação estrita, expressão de retorno
 */

$planoAtivo = "Pro";

// match compara com === (estrito) e retorna um valor diretamente
$desconto = match($planoAtivo) {
    "Gratuito" => 0,
    "Pro"      => 15,
    "Escolar"  => 30,
    "Premium"  => 50,
    default    => 0,
};

$nomeDesconto = match(true) {
    $desconto >= 50 => "Mega Desconto",
    $desconto >= 30 => "Desconto Institucional",
    $desconto >= 15 => "Desconto Profissional",
    default         => "Sem Desconto",
};

echo "=== Sistema de Planos — SlidePlay ===\n";
echo "Plano ativo: {$planoAtivo}\n";
echo "Desconto aplicado: {$desconto}%\n";
echo "Categoria: {$nomeDesconto}\n";