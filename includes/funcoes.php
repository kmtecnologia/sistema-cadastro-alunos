<?php

function normalizarTexto($texto)
{
    return mb_strtolower(trim($texto), 'UTF-8');
}

function contarAlunos()
{
    return count($_SESSION['nomes']);
}

function haAlunos()
{
    return contarAlunos() > 0;
}

function limiteAtingido()
{
    return contarAlunos() >= 10;
}

function buscarIndicePorNome($nomeBuscado)
{
    $nomeBuscado = normalizarTexto($nomeBuscado);

    foreach ($_SESSION['nomes'] as $indice => $nome) {
        if (normalizarTexto($nome) === $nomeBuscado) {
            return $indice;
        }
    }

    return -1;
}

function calcularMediaTurma()
{
    if (!haAlunos()) {
        return 0;
    }

    $soma = array_sum($_SESSION['notas']);
    return $soma / contarAlunos();
}

function formatarNota($nota)
{
    return number_format((float) $nota, 2, ',', '.');
}
