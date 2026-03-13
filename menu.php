<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Menu Principal';
include 'includes/cabecalho.php';
?>

<h2>Menu Principal</h2>
<p>Escolha uma das opções abaixo:</p>

<div class="botoes-menu">
    <form action="cadastrar.php" method="get">
        <button type="submit">Cadastrar aluno</button>
    </form>

    <form action="listar.php" method="get">
        <button type="submit">Listar alunos</button>
    </form>

    <form action="buscar.php" method="get">
        <button type="submit">Buscar aluno pelo nome</button>
    </form>

    <form action="media_turma.php" method="get">
        <button type="submit">Calcular média da turma</button>
    </form>

    <form action="sair.php" method="post">
        <button type="submit">Sair</button>
    </form>
</div>

<div class="card">
    <p><strong>Total de alunos cadastrados:</strong> <?= contarAlunos(); ?> / 10</p>
</div>

<?php include 'includes/rodape.php'; ?>
