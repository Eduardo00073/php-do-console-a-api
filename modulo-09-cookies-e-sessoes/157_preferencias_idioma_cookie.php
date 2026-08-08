<?php
/**
 * Exercício 157 — Preferência de Idioma com Cookie
 *
 * @description Alterna o idioma da interface baseado no valor de cookie.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    i18n básico com cookies
 */
if (isset($_GET['lang'])) {
    setcookie("lang", $_GET['lang'], time() + (86400 * 30), "/");
    header("Location: 157_preferencias_idioma_cookie.php");
    exit;
}

$lang = $_COOKIE['lang'] ?? 'pt';

$textos = [
    'pt' => ['titulo' => 'Bem-vindo ao Portal', 'sub' => 'Aulas de Robótica e Programação'],
    'en' => ['titulo' => 'Welcome to the Portal', 'sub' => 'Robotics and Programming Classes'],
];

$t = $textos[$lang] ?? $textos['pt'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Idioma Cookie</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <a href="?lang=pt">Português 🇧🇷</a> | <a href="?lang=en">English 🇺🇸</a>
    <h2><?= $t['titulo'] ?></h2>
    <p><?= $t['sub'] ?></p>
</body>
</html>