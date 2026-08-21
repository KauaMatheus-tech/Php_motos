<?php

require_once "conexao.php";
require_once "funcoes.php";

$id = $_GET["id"] ?? 0;

if (!validarInteiro($id, 1)) {
    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();

$moto = $resultado->fetch_assoc();

if (!$moto) {
    header("Location: listar.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Editar Moto</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {

            font-family: Arial, sans-serif;

            background-color: #f4f6f9;

            display: flex;
            justify-content: center;
            align-items: center;

            min-height: 100vh;

            flex-direction: column;

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            background-image: url("https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1920&q=80");
        }

        form {

            background-color: #ffffff;

            padding: 30px;

            border-radius: 8px;

            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);

            width: 100%;

            max-width: 400px;
        }

        h2 {

            margin-bottom: 20px;

            color: #333;

            text-align: center;
        }

        label {

            display: block;

            margin-top: 10px;

            color: #555;

            font-weight: bold;

            font-size: 14px;
        }

        input {

            width: 100%;

            padding: 10px;

            border: 1px solid #ccc;

            border-radius: 4px;

            font-size: 14px;

            margin-top: 5px;
        }

        button {

            width: 100%;

            padding: 12px;

            background-color: #067c02;

            color: white;

            border: none;

            border-radius: 4px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            margin-top: 20px;
        }

        button:hover {

            background-color: #045a01;
        }

        .voltar {

            display: block;

            text-align: center;

            margin-top: 15px;

            color: #555;

            text-decoration: none;

            font-size: 14px;
        }

        .voltar:hover {

            color: #067c02;
        }

    </style>

</head>

<body>

    <form action="atualizar.php" method="POST">

        <h2>🏍️ Editar Moto</h2>

        <!-- ID da moto -->

        <input
            type="hidden"
            name="id"
            value="<?= escape($moto["id"]) ?>"
        >

        <!-- Marca -->

        <label>Marca:</label>

        <input
            type="text"
            name="marca"
            value="<?= escape($moto["marca"]) ?>"
            required
        >

        <!-- Modelo -->

        <label>Modelo:</label>

        <input
            type="text"
            name="modelo"
            value="<?= escape($moto["modelo"]) ?>"
            required
        >

        <!-- Ano -->

        <label>Ano:</label>

        <input
            type="number"
            name="ano"
            value="<?= escape($moto["ano"]) ?>"
            min="1900"
            max="2100"
            required
        >

        <!-- Cilindrada -->

        <label>Cilindrada (cc):</label>

        <input
            type="number"
            name="cilindrada"
            value="<?= escape($moto["cilindrada"]) ?>"
            min="1"
            required
        >

        <!-- Quantidade -->

        <label>Quantidade:</label>

        <input
            type="number"
            name="quantidade"
            value="<?= escape($moto["quantidade"]) ?>"
            min="0"
            required
        >

        <!-- Preço -->

        <label>Preço (R$):</label>

        <input
            type="number"
            step="0.01"
            name="preco"
            value="<?= escape($moto["preco"]) ?>"
            min="0"
            required
        >

        <button type="submit">
            💾 Salvar Alterações
        </button>

        <a href="listar.php" class="voltar">
            ← Voltar
        </a>

    </form>

</body>

</html>