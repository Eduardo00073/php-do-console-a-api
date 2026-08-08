<?php
/**
 * Exercício 024 — Nível de Acesso no Sistema
 *
 * @description Valida se o usuário logado é sócio, professor ou visitante.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    in_array, if/elseif, comparação de strings
 */

$usuarioLogado = "Gabriel";
$socios        = ["Eduardo", "Gabriel", "Heloisa"];
$professores   = ["Ana Paula", "Ricardo", "Cláudia"];

echo "=== Controle de Acesso — Sistema Escolar ===\n";
echo "Usuário: {$usuarioLogado}\n";

if (in_array($usuarioLogado, $socios)) {
    echo "Nível: ADMINISTRADOR\n";
    echo "Acesso: Total (financeiro, pedagógico, configurações)\n";
} elseif (in_array($usuarioLogado, $professores)) {
    echo "Nível: PROFESSOR\n";
    echo "Acesso: Lançar notas, frequência, relatórios\n";
} else {
    echo "Nível: VISITANTE\n";
    echo "Acesso: Apenas visualização de conteúdo público\n";
}