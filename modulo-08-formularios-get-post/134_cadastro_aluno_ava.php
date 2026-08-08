<?php
/**
 * Exercício 134 — Cadastro de Aluno no AVA com Validação
 *
 * @description Validação de campos obrigatórios e formato de e-mail em formulário POST.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    validação de formulário, mensagens de erro por campo
 */
$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $turma = $_POST['turma'] ?? '';

    if (empty($nome)) $erros[] = "O campo Nome é obrigatório.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Digite um e-mail válido.";
    if (empty($turma)) $erros[] = "Selecione uma turma.";

    if (empty($erros)) {
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Cadastro AVA</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Cadastro de Aluno — Escola de Tecnologia</h2>

    <?php if ($sucesso): ?>
        <p style="color: green;">✓ Aluno <?= htmlspecialchars($nome) ?> cadastrado com sucesso!</p>
    <?php else: ?>
        <?php if (!empty($erros)): ?>
            <ul style="color: red;">
                <?php foreach ($erros as $e): ?><li><?= $e ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST">
            <p><label>Nome Completo:</label><br><input type="text" name="nome"></p>
            <p><label>E-mail:</label><br><input type="email" name="email"></p>
            <p><label>Turma:</label><br>
                <select name="turma">
                    <option value="">Selecione...</option>
                    <option value="6A">6º Ano A</option>
                    <option value="7B">7º Ano B</option>
                    <option value="8C">8º Ano C</option>
                </select>
            </p>
            <button type="submit">Cadastrar</button>
        </form>
    <?php endif; ?>
</body>
</html>