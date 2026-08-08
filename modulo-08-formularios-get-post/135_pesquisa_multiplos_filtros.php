<?php
/**
 * Exercício 135 — Filtro de Busca com Múltiplos Parâmetros (GET)
 *
 * @description Filtra uma lista de exercícios por módulo e nível usando GET.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    filtros múltiplos GET, persistência de campos de filtro
 */
$busca = $_GET['busca'] ?? '';
$modulo = $_GET['modulo'] ?? 'todos';

$exercicios = [
    ["id" => 1, "titulo" => "Hello World", "mod" => "variaveis"],
    ["id" => 21, "titulo" => "Troca de Óleo MT-03", "mod" => "condicionais"],
    ["id" => 41, "titulo" => "Foguete Scratch", "mod" => "lacos"],
    ["id" => 81, "titulo" => "Saudação Vó Adelaide", "mod" => "funcoes"],
];

$filtrados = array_filter($exercicios, function($item) use ($busca, $modulo) {
    $matchBusca = empty($busca) || str_contains(strtolower($item['titulo']), strtolower($busca));
    $matchMod = ($modulo === 'todos') || ($item['mod'] === $modulo);
    return $matchBusca && $matchMod;
});
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Buscar Exercícios</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Pesquisar no Repositório de Exercícios</h2>
    <form method="GET">
        <input type="text" name="busca" placeholder="Termo..." value="<?= htmlspecialchars($busca) ?>">
        <select name="modulo">
            <option value="todos">Todos os Módulos</option>
            <option value="variaveis" <?= $modulo === 'variaveis' ? 'selected' : '' ?>>Variáveis</option>
            <option value="condicionais" <?= $modulo === 'condicionais' ? 'selected' : '' ?>>Condicionais</option>
            <option value="lacos" <?= $modulo === 'lacos' ? 'selected' : '' ?>>Laços</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <h3>Resultados (<?= count($filtrados) ?>):</h3>
    <ul>
        <?php foreach ($filtrados as $ex): ?>
            <li>#<?= $ex['id'] ?> - <?= $ex['titulo'] ?> (<?= $ex['mod'] ?>)</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>