<?php
/**
 * Exercício 141 — Formulário com Múltiplos Botões Submit
 *
 * @description Identifica qual botão de submit foi clicado no formulário.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    name do button submit, ações condicionais
 */
$acao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao_salvar'])) {
        $acao = "Rascunho do roteiro salvo com sucesso!";
    } elseif (isset($_POST['acao_publicar'])) {
        $acao = "Roteiro de aula PUBLICADO para os alunos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editor de Roteiro</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Elaboração de Roteiro — Robótica</h2>
    <?php if ($acao): ?><p style="color: blue;"><?= $acao ?></p><?php endif; ?>
    <form method="POST">
        <textarea name="conteudo" rows="4" cols="50" placeholder="Conteúdo da aula..."></textarea><br><br>
        <button type="submit" name="acao_salvar">Salvar Rascunho</button>
        <button type="submit" name="acao_publicar" style="background: green; color: white;">Publicar Aula</button>
    </form>
</body>
</html>