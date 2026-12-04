<?php

class Usuario {
    // Atributo privado para armazenar o nome de um usuário específico
    private $nome;

    // Construtor: recebe o nome e define o atributo usando o método SET
    public function __construct($nome = null) {
        if ($nome) {
            $this->setNome($nome);
        }
    }

    // Método GET: retorna o valor do atributo privado $nome
    public function getNome() {
        return $this->nome;
    }

    // Método SET: atribui ou altera o valor do atributo privado $nome
    public function setNome($nome) {
        $nomeLimpo = trim($nome);

        if (!empty($nomeLimpo)) {
            $this->nome = $nomeLimpo;
        }
    }

    // Lista todos os usuários cadastrados na sessão
    public static function listarTodos() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuarios'])) {
            $_SESSION['usuarios'] = array();
        }

        $listaUsuarios = array();

        foreach ($_SESSION['usuarios'] as $dados) {
            $usuarioObj = new Usuario();
            $usuarioObj->setNome($dados['nome']);
            $listaUsuarios[] = $usuarioObj;
        }

        return $listaUsuarios;
    }

    // Salva um novo usuário na sessão
    public static function cadastrar($nome) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $novoUsuario = new Usuario($nome);

        if ($novoUsuario->getNome()) {
            $_SESSION['usuarios'][] = array(
                'nome' => $novoUsuario->getNome()
            );
        }
    }
}
?>
