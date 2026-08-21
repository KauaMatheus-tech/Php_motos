<?php

require_once "conexao.php";
require_once "funcoes.php";

// Recebe o texto da pesquisa
$pesquisa = $_GET["pesquisa"] ?? "";

// Se o usuário pesquisou alguma coisa
if ($pesquisa !== "") {

    $stmt = $conn->prepare("
        SELECT id, marca, modelo, ano, cilindrada, quantidade, preco
        FROM usuarios
        WHERE marca LIKE ? OR modelo LIKE ?
        ORDER BY marca, modelo
    ");

    // Permite encontrar a palavra em qualquer parte do campo
    $termo = "%" . $pesquisa . "%";

    $stmt->bind_param("ss", $termo, $termo);

    $stmt->execute();

    $resultado = $stmt->get_result();

} else {

    // Sem pesquisa, mostra todas as motos
    $sql = "
        SELECT id, marca, modelo, ano, cilindrada, quantidade, preco
        FROM usuarios
        ORDER BY marca, modelo
    ";

    $resultado = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Lista de Motos</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {

            font-family: Arial, sans-serif;

            text-align: center;

            background-image: url("https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1920&q=80");

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            background-attachment: fixed;

            margin: 0;

            padding: 0;

        }

        .content {

            margin-top: 30px;

            background: rgba(255, 255, 255, 0.95);

            width: 90%;

            max-width: 1200px;

            margin-left: auto;

            margin-right: auto;

            padding: 25px;

            border-radius: 10px;

            box-shadow: 0 4px 12px rgba(0,0,0,0.3);

        }

        h2 {

            color: #222;

            margin-bottom: 20px;

        }

        /* BARRA DE PESQUISA */

        .form-pesquisa {

            display: flex;

            justify-content: center;

            align-items: center;

            width: 100%;

            max-width: 600px;

            margin: 25px auto;

        }

        .form-pesquisa input {

            flex: 1;

            padding: 13px 15px;

            border: 2px solid #007bff;

            border-right: none;

            border-radius: 7px 0 0 7px;

            font-size: 16px;

            outline: none;

        }

        .form-pesquisa input:focus {

            border-color: #0056b3;

        }

        .form-pesquisa button {

            padding: 13px 20px;

            border: none;

            background: #007bff;

            color: white;

            border-radius: 0 7px 7px 0;

            font-size: 18px;

            cursor: pointer;

        }

        .form-pesquisa button:hover {

            background: #0056b3;

        }

        /* BOTÕES */

        a.btn {

            display: inline-block;

            padding: 10px 15px;

            margin: 5px;

            text-decoration: none;

            color: white;

            background: #007bff;

            border-radius: 5px;

            font-weight: bold;

        }

        a.btn:hover {

            background: #0056b3;

        }

        .inicio {

            background: #6c757d !important;

        }

        .inicio:hover {

            background: #545b62 !important;

        }

        /* TABELA */

        table {

            margin: 25px auto;

            border-collapse: collapse;

            width: 100%;

            background: #fff;

            box-shadow: 0 4px 12px rgba(0,0,0,0.1);

        }

        th,
        td {

            padding: 12px;

            text-align: center;

            border: 1px solid #ddd;

        }

        th {

            background-color: #007bff;

            color: white;

        }

        tr:nth-child(even) {

            background-color: #f2f2f2;

        }

        tr:hover {

            background-color: #e9ecef;

        }

        /* LINKS DE AÇÃO */

        .editar {

            color: #067c02;

            font-weight: bold;

            text-decoration: none;

        }

        .editar:hover {

            text-decoration: underline;

        }

        .excluir {

            color: #dc3545;

            font-weight: bold;

            text-decoration: none;

        }

        .excluir:hover {

            text-decoration: underline;

        }

        .vazio {

            text-align: center;

            padding: 20px;

            font-weight: bold;

            color: #555;

        }

        /* TEXTO DA PESQUISA */

        .resultado-pesquisa {

            margin-top: 10px;

            color: #555;

            font-size: 15px;

        }

    </style>

</head>

<body>

    <div class="content">

        <h2>🏍️ Lista de Motos</h2>


        <!-- BOTÕES -->

        <a href="cadastro.php" class="btn">

            🏍️ Cadastrar Nova Moto

        </a>

        <a href="index.php" class="btn inicio">

            🏠 Início

        </a>


        <!-- PESQUISA -->

        <form method="GET" action="listar.php" class="form-pesquisa">

            <input

                type="text"

                name="pesquisa"

                placeholder="🔍 Pesquisar por marca ou modelo..."

                value="<?= escape($pesquisa) ?>"

            >

            <button type="submit">

                🔍

            </button>

        </form>


        <?php if ($pesquisa !== ""): ?>

            <div class="resultado-pesquisa">

                🔎 Resultados para:

                <strong><?= escape($pesquisa) ?></strong>

            </div>

        <?php endif; ?>


        <!-- TABELA -->

        <table>

            <tr>

                <th>ID</th>

                <th>Marca</th>

                <th>Modelo</th>

                <th>Ano</th>

                <th>Cilindrada</th>

                <th>Quantidade</th>

                <th>Preço</th>

                <th>Ações</th>

            </tr>


            <?php if ($resultado && $resultado->num_rows > 0): ?>

                <?php while ($moto = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td>

                            <?= escape($moto['id']) ?>

                        </td>

                        <td>

                            <?= escape($moto['marca']) ?>

                        </td>

                        <td>

                            <?= escape($moto['modelo']) ?>

                        </td>

                        <td>

                            <?= escape($moto['ano']) ?>

                        </td>

                        <td>

                            <?= escape($moto['cilindrada']) ?> cc

                        </td>

                        <td>

                            <?= escape($moto['quantidade']) ?>

                        </td>

                        <td>

                            R$ <?= number_format(

                                $moto['preco'],

                                2,

                                ',',

                                '.'

                            ) ?>

                        </td>

                        <td>

                            <a

                                href="editar.php?id=<?= $moto['id'] ?>"

                                class="editar"

                            >

                                ✏️ Editar

                            </a>

                            |

                            <a

                                href="excluir.php?id=<?= $moto['id'] ?>"

                                class="excluir"

                                onclick="return confirm('Tem certeza que deseja excluir esta moto?');"

                            >

                                🗑️ Excluir

                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8" class="vazio">

                        🔍 Nenhuma moto encontrada.

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</body>

</html>