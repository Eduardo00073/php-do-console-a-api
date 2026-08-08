<?php
/**
 * Exercício 144 — Formulário com Reset e Preservação de Campos
 *
 * @description Mantém os valores preenchidos nos campos após submit.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    preservação de estado em formulários (repopulating inputs)
 */
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Formulário Persistente</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Contato Prof. Eduardo</h2>
    <form method="POST">
        <p><label>Nome:</label><br><input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>"></p>
        <p><label>E-mail:</label><br><input type="email" name="email" value="<?= htmlspecialchars($email) ?>"></p>
        <button type="submit">Enviar</button>
        <a href="?"><button type="button">Limpar Tudo</button></a>
    </form>
</body>
</html>