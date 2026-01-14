<?php
include "conexao.php";
session_start();

// Garante que o método é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?status=acesso-negado&origem=login#login");
    exit;
}


$email = $_POST['email'] ?? '';
$senha = $_POST['password'] ?? '';

// Verifica se há campos vazios
if (empty($email) || empty($senha)) {
    echo "campos_vazios";
    exit;
}

// Busca o usuário pelo e-mail
$stmt = $conexao->prepare("SELECT * FROM usuario WHERE email = :email LIMIT 1");
$stmt->bindParam(':email', $email);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se o e-mail existe
if (!$usuario) {
    echo "usuario_inexistente";
    exit;
}

// Verifica a senha
if (!password_verify($senha, $usuario['senha'])) {
    echo "senha_incorreta";
    exit;
}

// Se tudo certo → cria a sessão
$_SESSION['email'] = $usuario['email'];
$_SESSION['nome']  = $usuario['nome'];
$_SESSION['id']    = $usuario['idUsuario'];
$_SESSION['tipo_usuario'] = $usuario['tipoUsuario'];

echo "sucesso";
?>
