<?php
include "conexao.php";

// Verifica o método da requisição
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?status=acesso-negado&origem=cadastro#contact");
    exit;
}



// Recebe dados do formulário
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['password'] ?? '';
$tipoUsuario = 'aluno'; // padrão

// Valida campos obrigatórios
if (empty($nome) || empty($email) || empty($senha)) {
    echo "campos_vazios";
    exit;
}

// Verifica se o e-mail já existe
$verifica = $conexao->prepare("SELECT idUsuario FROM usuario WHERE email = :email");
$verifica->bindParam(':email', $email);
$verifica->execute();

if ($verifica->rowCount() > 0) {
    echo "email_existente";
    exit;
}

// Criptografa a senha
$senhaCripto = password_hash($senha, PASSWORD_DEFAULT);

// Tenta inserir o usuário
try {
    $stmt = $conexao->prepare("
        INSERT INTO usuario (nome, email, senha, tipoUsuario) 
        VALUES (:nome, :email, :senha, :tipoUsuario)
    ");
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senhaCripto);
    $stmt->bindParam(':tipoUsuario', $tipoUsuario);
    $stmt->execute();

    echo "sucesso";
} catch (PDOException $e) {
    echo "erro";
}
?>
