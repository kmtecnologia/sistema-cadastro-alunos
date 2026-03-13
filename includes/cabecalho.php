<?php
if (!isset($titulo)) {
    $titulo = 'Sistema de Cadastro de Alunos';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>Sistema de Cadastro de Alunos</h1>
        </header>
