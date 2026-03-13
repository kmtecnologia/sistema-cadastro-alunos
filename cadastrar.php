<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Cadastrar Aluno';
include 'includes/cabecalho.php';
?>

<h2>Cadastrar Aluno</h2>

<?php if (limiteAtingido()): ?>
    <div class="mensagem erro">
        O limite de 10 alunos foi atingido. Não é possível cadastrar novos alunos.
    </div>

    <div class="botoes-acao">
        <a class="botao-link" href="menu.php">Voltar ao menu</a>
    </div>
<?php else: ?>
    <form class="formulario" action="salvar_aluno.php" method="post">
        <div>
            <label for="nome">Nome do aluno:</label>
            <input type="text" name="nome" id="nome" required>
        </div>

        <div>
            <label for="idade">Idade:</label>
            <input type="number" name="idade" id="idade" min="1" step="1" required>
        </div>

        <div>
            <label for="curso">Curso:</label>
            <input type="text" name="curso" id="curso" required>
        </div>

        <div>
            <label for="nota">Nota final:</label>
            <input type="number" name="nota" id="nota" min="0" max="10" step="0.01" required>
        </div>

        <div class="botoes-acao">
            <button type="submit">Cadastrar</button>
            <a class="botao-link" href="menu.php">Voltar ao menu</a>
        </div>
    </form>
<?php endif; ?>

<?php include 'includes/rodape.php'; ?>
