<?php
// Inicia a sessão para conseguir ler os dados salvos
session_start();

require_once 'Usuario.php';

// Busca a lista de usuários através do método estático
$usuarios = Usuario::listarTodos();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>

    <?php
    // Verifica se o array de usuários está vazio
    if (empty($usuarios)) {
        echo "<p><strong>Alerta:</strong> Não há registros cadastrados!</p>";
        echo '<p><a href="form.php">Clique aqui para incluir um novo nome</a></p>';
    } else {
        // Se houver registros, exibe a lista
        echo "<ul>";

        foreach ($usuarios as $usuario) {
            echo "<li>" . htmlspecialchars($usuario->getNome(), ENT_QUOTES, 'UTF-8') . "</li>";
        }

        echo "</ul>";

        // Link para cadastrar novos valores mesmo se já houver registros
        echo '<p><a href="form.php">Cadastrar novo nome</a></p>';
    }
    ?>
</body>
</html>
