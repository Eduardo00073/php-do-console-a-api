<?php
/**
 * Exercício 140 — Validação de Confirmação de Senha
 *
 * @description Valida se a senha e a confirmação coincidem antes de cadastrar.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    comparação de senhas, validação de segurança
 */
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';

    if (strlen($senha) < 6) {
        $mensagem = "<span style='color:red;'>A senha deve ter pelo menos 6 caracteres.</span>";
    } elseif ($senha !== $confirma) {
        $mensagem = "<span style='color:red;'>As senhas não coincidem!</span>";
    } else {
        $mensagem = "<span style='color:green;'>✓ Senha alterada com sucesso!</span>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Alterar Senha</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Painel Link in Bio — Alterar Senha</h2>
    <?= $mensagem ?>
    <form method="POST" style="margin-top: 15px;">
        <p><label>Nova Senha:</label><br><input type="password" name="senha" required></p>
        <p><label>Confirme a Nova Senha:</label><br><input type="password" name="confirma" required></p>
        <button type="submit">Atualizar Senha</button>
    </form>
</body>
</html>