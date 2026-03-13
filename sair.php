<?php
require_once 'includes/inicializacao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: menu.php');
    exit;
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

$titulo = 'Sistema Encerrado';
include 'includes/cabecalho.php';
?>

<h2>Sistema encerrado</h2>

<div class="mensagem sucesso">
    A execução do sistema foi finalizada com sucesso.
</div>

<div class="botoes-acao">
    <a class="botao-link" href="index.php">Iniciar novamente</a>
</div>

<?php include 'includes/rodape.php'; ?>
