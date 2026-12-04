<?php
require_once 'Usuario.php';

// Verifica se os dados foram enviados via POST
if (isset($_POST['nome'])) {
    // Chama o método estático de cadastro passando o nome do formulário
    Usuario::cadastrar($_POST['nome']);
}

// Redireciona de volta para a página principal
header("Location: index.php");
exit;
?>
