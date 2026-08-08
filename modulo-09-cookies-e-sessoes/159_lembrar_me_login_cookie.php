<?php
/**
 * Exercício 159 — Recurso 'Lembrar-me' com Cookie Seguro
 *
 * @description Simula a funcionalidade de manter usuário conectado por cookie.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    lembrar-me cookie, persistência de acesso
 */
$usuarioSalvo = $_COOKIE['lembrar_usuario'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['usuario'] ?? '';
    if (isset($_POST['lembrar'])) {
        setcookie("lembrar_usuario", $u, time() + (86400 * 7), "/");
    } else {
        setcookie("lembrar_usuario", "", time() - 3600, "/");
    }
    $usuarioSalvo = $u;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Lembrar-me Cookie</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Login AVA — Escola de Tecnologia</h2>
    <form method="POST">
        <p><label>Usuário:</label><br>
        <input type="text" name="usuario" value="<?= htmlspecialchars($usuarioSalvo) ?>" required></p>
        <p><label><input type="checkbox" name="lembrar" <?= $usuarioSalvo ? 'checked' : '' ?>> Lembrar meu usuário por 7 dias</label></p>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>