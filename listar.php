<?php
require_once 'includes/inicializacao.php';
require_once 'includes/funcoes.php';

$titulo = 'Listar Alunos';
include 'includes/cabecalho.php';
?>

<h2>Alunos Cadastrados</h2>

<?php if (!haAlunos()): ?>
    <div class="mensagem info">
        Não há registros para exibição.
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Idade</th>
                <th>Curso</th>
                <th>Nota final</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['nomes'] as $indice => $nome): ?>
                <tr>
                    <td><?= htmlspecialchars($nome); ?></td>
                    <td><?= $_SESSION['idades'][$indice]; ?></td>
                    <td><?= htmlspecialchars($_SESSION['cursos'][$indice]); ?></td>
                    <td><?= formatarNota($_SESSION['notas'][$indice]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<div class="botoes-acao">
    <a class="botao-link" href="menu.php">Voltar ao menu</a>
</div>

<?php include 'includes/rodape.php'; ?>
