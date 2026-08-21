<?php

require_once "conexao.php";
require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id          = $_POST["id"] ?? 0;
    $marca       = $_POST["marca"] ?? '';
    $modelo      = $_POST["modelo"] ?? '';
    $ano         = $_POST["ano"] ?? '';
    $cilindrada  = $_POST["cilindrada"] ?? '';
    $quantidade  = $_POST["quantidade"] ?? '';
    $preco       = $_POST["preco"] ?? '';

    // Validações

    if (!validarInteiro($id, 1)) {
        die("Erro: ID inválido.");
    }

    if (!validarTexto($marca)) {
        die("Erro: A marca é obrigatória.");
    }

    if (!validarTexto($modelo)) {
        die("Erro: O modelo é obrigatório.");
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
        die("Erro: O preço é inválido.");
    }

    // Atualização segura usando Prepared Statement

    $stmt = $conn->prepare(
        "UPDATE usuarios 
         SET marca=?, modelo=?, ano=?, cilindrada=?, quantidade=?, preco=? 
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssiiidi",
        $marca,
        $modelo,
        $ano,
        $cilindrada,
        $quantidade,
        $preco,
        $id
    );

    if ($stmt->execute()) {

        $stmt->close();
        $conn->close();

        header("Location: listar.php");
        exit;

    } else {

        echo "Erro ao atualizar: " . $stmt->error;
    }
}
?>