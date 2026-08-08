<?php
/**
 * Exercício 149 — Iniciando Sessões com session_start()
 *
 * @description Inicializa o mecanismo de sessões e grava dados no servidor.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    session_start(), $_SESSION, persistência em memória
 */
session_start();

$_SESSION['usuario'] = "Prof. Eduardo Junior";
$_SESSION['perfil'] = "Administrador";
$_SESSION['login_time'] = date("H:i:s");

?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Início de Sessão</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Sessão Iniciada no Servidor!</h2>
    <p>Dados gravados em <code>$_SESSION</code>.</p>
    <a href="150_verificando_sessao.php">Acessar Área Restrita »</a>
</body>
</html>