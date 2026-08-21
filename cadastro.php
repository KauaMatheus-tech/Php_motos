<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Cadastrar Moto</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {

            font-family: Arial, sans-serif;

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

        input,
        select {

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

            background-color: #007bff;

            color: white;

            border: none;

            border-radius: 4px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            margin-top: 20px;
        }

        button:hover {

            background-color: #0056b3;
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

            color: #007bff;
        }

    </style>

</head>

<body>

    <form action="salvar.php" method="POST">

        <h2>🏍️ Cadastrar Moto</h2>

        <label>Marca:</label>

        <input
            type="text"
            name="marca"
            placeholder="Ex: Yamaha"
            required
        >

        <label>Modelo:</label>

        <input
            type="text"
            name="modelo"
            placeholder="Ex: FZ25"
            required
        >

        <label>Ano:</label>

        <input
            type="number"
            name="ano"
            placeholder="Ex: 2026"
            min="1900"
            max="2100"
            required
        >

        <label>Cilindrada (cc):</label>

        <input
            type="number"
            name="cilindrada"
            placeholder="Ex: 250"
            required
        >

        <label>Quantidade:</label>

        <input
            type="number"
            name="quantidade"
            placeholder="Ex: 5"
            min="0"
            required
        >

        <label>Preço (R$):</label>

        <input
            type="number"
            step="0.01"
            name="preco"
            placeholder="Ex: 21990.00"
            min="0"
            required
        >

        <button type="submit">
            🏍️ Cadastrar Moto
        </button>

        <a href="index.php" class="voltar">
            ← Voltar
        </a>

    </form>

</body>

</html>