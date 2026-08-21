<?php

require_once "conexao.php";
require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $marca       = $_POST["marca"] ?? '';
    $modelo      = $_POST["modelo"] ?? '';
    $ano         = $_POST["ano"] ?? '';
    $cilindrada  = $_POST["cilindrada"] ?? '';
    $quantidade  = $_POST["quantidade"] ?? '';
    $preco       = $_POST["preco"] ?? '';

    // Validações no Back-end

    if (!validarTexto($marca)) {
        die("Erro: A marca da moto é obrigatória.");
    }

    if (!validarTexto($modelo)) {
        die("Erro: O modelo da moto é obrigatório.");
    }

    if (!validarInteiro($ano, 1900)) {
        die("Erro: Ano inválido.");
    }

    if (!validarInteiro($cilindrada, 1)) {
        die("Erro: Cilindrada inválida.");
    }

    if (!validarInteiro($quantidade, 0)) {
        die("Erro: Quantidade inválida.");
    }

    if (!validarPreco($preco)) {
        die("Erro: O preço não pode ser negativo.");
    }

    // Gravação segura usando Prepared Statement

    $stmt = $conn->prepare(
        "INSERT INTO usuarios 
        (marca, modelo, ano, cilindrada, quantidade, preco) 
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssiiid",
        $marca,
        $modelo,
        $ano,
        $cilindrada,
        $quantidade,
        $preco
    );

    if ($stmt->execute()) {

        $stmt->close();
        $conn->close();

        header("Location: listar.php");
        exit;

    } else {

        echo "Erro ao cadastrar a moto: " . $stmt->error;
    }
}
?>