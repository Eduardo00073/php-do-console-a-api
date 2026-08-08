<?php
/**
 * Exercício 122 — Diferença entre require e include
 *
 * @description Demonstra que require interrompe a execução se o arquivo faltar,
 *              enquanto include apenas gera um Warning.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    include vs require, tratamento de erros de importação
 */

echo "=== Teste de Requerimento de Arquivos ===\n";

// include_once evita redefinição de funções/classes
include_once __DIR__ . '/116_intro_web_html_php.php';

echo "\nScript continuou executando após include_once com sucesso!\n";