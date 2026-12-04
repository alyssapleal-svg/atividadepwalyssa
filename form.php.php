<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
</head>
<body>
    <h1>Cadastrar Novo Usuário</h1>

    <!-- Formulário que envia os dados pelo método POST -->
    <form action="salvar.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
        <button type="submit">Salvar</button>
    </form>

    <br>

    <a href="index.php">Voltar para a Lista</a>
</body>
</html>
