<?php
/**
 * Exercício 127 — Gerador de Campo Select HTML
 *
 * @description Preenche dinamicamente uma tag <select> marcando a opção selecionada.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    select/options dinâmicos, atributo selected
 */

$materias = [
    "scratch"   => "Lógica de Programação com Scratch",
    "microbit"  => "Robótica Educacional com Micro:bit",
    "arduino"   => "Eletrônica Aplicada e Arduino",
    "php"       => "Desenvolvimento Web com PHP",
];

$selecionadoAtual = "microbit";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Filtro de Disciplina</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <label for="materia">Escolha a Disciplina:</label>
    <select name="materia" id="materia" style="padding: 8px; font-size: 1rem;">
        <?php foreach ($materias as $chave => $nome): ?>
            <option value="<?= $chave ?>" <?= ($chave === $selecionadoAtual) ? 'selected' : '' ?>>
                <?= $nome ?>
            </option>
        <?php endforeach; ?>
    </select>
</body>
</html>