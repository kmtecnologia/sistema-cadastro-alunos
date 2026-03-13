<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Buscar Aluno';
include 'includes/cabecalho.php';
?>

<h2>Buscar Aluno pelo Nome</h2>

<form class="formulario" action="resultado_busca.php" method="post">
    <div>
        <label for="nome_busca">Digite o nome do aluno:</label>
        <input type="text" name="nome_busca" id="nome_busca" required>
    </div>

    <div class="botoes-acao">
        <button type="submit">Buscar</button>
        <a class="botao-link" href="menu.php">Voltar ao menu</a>
    </div>
</form>

<?php include 'includes/rodape.php'; ?>
