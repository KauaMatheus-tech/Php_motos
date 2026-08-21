<?php

// Valida texto obrigatório
function validarTexto($valor)
{
    $valor = trim($valor);

    return !empty($valor);
}


// Valida número inteiro
function validarInteiro($valor, $min = 0)
{
    if (
        !filter_var($valor, FILTER_VALIDATE_INT)
        && $valor !== 0
        && $valor !== "0"
    ) {
        return false;
    }

    return (int)$valor >= $min;
}


// Valida o ano da moto
function validarAno($ano)
{
    $anoAtual = date("Y");

    if (!validarInteiro($ano, 1900)) {
        return false;
    }

    return (int)$ano <= $anoAtual;
}


// Valida a cilindrada da moto
function validarCilindrada($cilindrada)
{
    return validarInteiro($cilindrada, 1);
}


// Valida quantidade
function validarQuantidade($quantidade)
{
    return validarInteiro($quantidade, 0);
}


// Valida valor monetário / preço
function validarPreco($valor)
{
    if (!is_numeric($valor)) {
        return false;
    }

    return (float)$valor >= 0;
}


// Escapa código para evitar vulnerabilidade XSS no HTML
function escape($texto)
{
    return htmlspecialchars(
        $texto,
        ENT_QUOTES,
        'UTF-8'
    );
}