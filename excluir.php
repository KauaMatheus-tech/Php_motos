<?php

require_once "conexao.php";
require_once "funcoes.php";

$id = $_GET["id"] ?? 0;

if (validarInteiro($id, 1)) {

    $stmt = $conn->prepare(
        "DELETE FROM usuarios WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        die("Erro ao excluir a moto: " . $stmt->error);
    }

    $stmt->close();
}

$conn->close();

header("Location: listar.php");
exit;