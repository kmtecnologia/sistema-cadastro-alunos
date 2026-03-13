<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Média da Turma';
include 'includes/cabecalho.php';
?>

<h2>Cálculo da Média da Turma</h2>

<?php if (!haAlunos()): ?>
    <div class="mensagem info">
        Não é possível calcular a média, pois não existem alunos cadastrados.
    </div>
<?php else: ?>
    <?php $media = calcularMediaTurma(); ?>

    <div class="card">
        <p>A média das notas da turma é:</p>
        <div class="destaque"><?= formatarNota($media); ?></div>
    </div>
<?php endif; ?>

<div class="botoes-acao">
    <a class="botao-link" href="menu.php">Voltar ao menu</a>
</div>

<?php include 'includes/rodape.php'; ?>
