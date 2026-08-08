<?php
/**
 * Exercício 148 — Excluindo Cookies do Navegador
 *
 * @description Remove um cookie definindo sua data de expiração no passado.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    removendo cookies, tempo negativo
 */

setcookie("tema_preferido", "", time() - 3600, "/");

?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Cookie Deletado</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Cookie Deletado com Sucesso!</h2>
    <p>O cookie de preferência foi removido.</p>
    <a href="147_lendo_cookies_tema.php">Voltar para teste de tema »</a>
</body>
</html>