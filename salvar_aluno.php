<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Salvar Aluno';
include 'includes/cabecalho.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="mensagem erro">Acesso inválido.</div>';
    echo '<div class="botoes-acao"><a class="botao-link" href="menu.php">Voltar ao menu</a></div>';
    include 'includes/rodape.php';
    exit;
}

if (limiteAtingido()) {
    echo '<div class="mensagem erro">O limite de 10 alunos foi atingido.</div>';
    echo '<div class="botoes-acao"><a class="botao-link" href="menu.php">Voltar ao menu</a></div>';
    include 'includes/rodape.php';
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$idade = trim((string) ($_POST['idade'] ?? ''));
$curso = trim($_POST['curso'] ?? '');
$nota = trim((string) ($_POST['nota'] ?? ''));

$erros = [];

if ($nome === '') {
    $erros[] = 'O nome do aluno é obrigatório.';
}

if ($idade === '' || filter_var($idade, FILTER_VALIDATE_INT) === false) {
    $erros[] = 'A idade deve ser um número inteiro.';
} elseif ((int) $idade <= 0) {
    $erros[] = 'A idade deve ser maior que zero.';
}

if ($curso === '') {
    $erros[] = 'O curso é obrigatório.';
}

$nota = str_replace(',', '.', $nota);

if ($nota === '' || !is_numeric($nota)) {
    $erros[] = 'A nota deve ser um número válido.';
} elseif ((float) $nota < 0 || (float) $nota > 10) {
    $erros[] = 'A nota deve estar entre 0 e 10.';
}

if (!empty($erros)) {
    echo '<div class="mensagem erro">Ocorreram erros no cadastro:</div>';
    echo '<ul class="lista-erros">';
    foreach ($erros as $erro) {
        echo '<li>' . htmlspecialchars($erro) . '</li>';
    }
    echo '</ul>';
    echo '<div class="botoes-acao">';
    echo '<a class="botao-link" href="cadastrar.php">Voltar ao cadastro</a>';
    echo '<a class="botao-link" href="menu.php">Ir ao menu</a>';
    echo '</div>';

    include 'includes/rodape.php';
    exit;
}

$_SESSION['nomes'][] = $nome;
$_SESSION['idades'][] = (int) $idade;
$_SESSION['cursos'][] = $curso;
$_SESSION['notas'][] = (float) $nota;
?>

<div class="mensagem sucesso">
    Aluno cadastrado com sucesso!
</div>

<div class="card">
    <p><strong>Nome:</strong> <?= htmlspecialchars($nome); ?></p>
    <p><strong>Idade:</strong> <?= (int) $idade; ?></p>
    <p><strong>Curso:</strong> <?= htmlspecialchars($curso); ?></p>
    <p><strong>Nota final:</strong> <?= formatarNota((float) $nota); ?></p>
</div>

<div class="botoes-acao">
    <a class="botao-link" href="cadastrar.php">Cadastrar outro aluno</a>
    <a class="botao-link" href="menu.php">Voltar ao menu</a>
</div>

<?php include 'includes/rodape.php'; ?>
