<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Resultado da Busca';
include 'includes/cabecalho.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="mensagem erro">Acesso inválido.</div>';
    echo '<div class="botoes-acao"><a class="botao-link" href="menu.php">Voltar ao menu</a></div>';
    include 'includes/rodape.php';
    exit;
}

$nomeBusca = trim($_POST['nome_busca'] ?? '');

if ($nomeBusca === '') {
    echo '<div class="mensagem erro">Informe um nome para realizar a busca.</div>';
    echo '<div class="botoes-acao"><a class="botao-link" href="buscar.php">Voltar à busca</a></div>';
    include 'includes/rodape.php';
    exit;
}

if (!haAlunos()) {
    echo '<div class="mensagem info">Não há alunos cadastrados para pesquisa.</div>';
    echo '<div class="botoes-acao"><a class="botao-link" href="menu.php">Voltar ao menu</a></div>';
    include 'includes/rodape.php';
    exit;
}

$indice = buscarIndicePorNome($nomeBusca);

if ($indice === -1):
?>
    <div class="mensagem erro">
        Aluno não encontrado.
    </div>
<?php else: ?>
    <?php
        $nome = $_SESSION['nomes'][$indice];
        $idade = $_SESSION['idades'][$indice];
        $curso = $_SESSION['cursos'][$indice];
        $nota = $_SESSION['notas'][$indice];
    ?>

    <div class="mensagem sucesso">
        Aluno encontrado com sucesso!
    </div>

    <div class="card">
        <p><strong>Nome:</strong> <?= htmlspecialchars($nome); ?></p>
        <p><strong>Idade:</strong> <?= $idade; ?></p>
        <p><strong>Curso:</strong> <?= htmlspecialchars($curso); ?></p>
        <p><strong>Nota final:</strong> <?= formatarNota($nota); ?></p>
    </div>
<?php endif; ?>

<div class="botoes-acao">
    <a class="botao-link" href="buscar.php">Nova busca</a>
    <a class="botao-link" href="menu.php">Voltar ao menu</a>
</div>

<?php include 'includes/rodape.php'; ?>
