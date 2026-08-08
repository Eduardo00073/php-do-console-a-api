<?php
/**
 * Exercício 081 — Função: Saudação para a Vó Adelaide
 *
 * @description Primeira função com parâmetro e retorno.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    function, parâmetro, return
 */

function enviarMensagem($nome, $parentesco = "amigo") {
    return "Olá, {$parentesco} {$nome}! Tudo bem por aí? Saudades!";
}

echo "=== Mensagens ===\n";
echo enviarMensagem("Adelaide", "Vó") . "\n";
echo enviarMensagem("Gabriel", "sócio") . "\n";
echo enviarMensagem("Heloisa") . "\n"; // Usa o default "amigo"