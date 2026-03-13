<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['nomes'])) {
    $_SESSION['nomes'] = [];
}

if (!isset($_SESSION['idades'])) {
    $_SESSION['idades'] = [];
}

if (!isset($_SESSION['cursos'])) {
    $_SESSION['cursos'] = [];
}

if (!isset($_SESSION['notas'])) {
    $_SESSION['notas'] = [];
}
