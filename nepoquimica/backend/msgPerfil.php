<?php
session_start();
if (!isset($_SESSION['id'])) {
    echo "erro: Sessão expirada. Faça login novamente.";
    exit;
}

include "conexao.php";
$idUsuario = $_SESSION['id'];
$acao = $_POST['acao'] ?? '';

try {
    switch ($acao) {
        case 'atualizar':
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);
            if ($nome == "" || $email == "") {
                echo "erro: Preencha todos os campos.";
                exit;
            }

            $stmt = $conexao->prepare("UPDATE usuario SET nome = :nome, email = :email WHERE idUsuario = :id");
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $idUsuario);
            $stmt->execute();

            $_SESSION['nome'] = $nome;
            $_SESSION['email'] = $email;

            echo "ok: Perfil atualizado com sucesso!";
            break;

        case 'senha':
            $nova = $_POST['nova_senha'] ?? '';
            $confirma = $_POST['confirmar_senha'] ?? '';
            if ($nova == "" || $confirma == "") {
                echo "erro: Preencha todos os campos de senha.";
                exit;
            }
            if ($nova !== $confirma) {
                echo "erro: As senhas não coincidem.";
                exit;
            }

            $hash = password_hash($nova, PASSWORD_DEFAULT);
            $stmt = $conexao->prepare("UPDATE usuario SET senha = :senha WHERE idUsuario = :id");
            $stmt->bindParam(':senha', $hash);
            $stmt->bindParam(':id', $idUsuario);
            $stmt->execute();

            echo "ok: Senha alterada com sucesso!";
            break;

        case 'excluir':
            $stmt = $conexao->prepare("DELETE FROM usuario WHERE idUsuario = :id");
            $stmt->bindParam(':id', $idUsuario);
            $stmt->execute();

            session_destroy();
            echo "ok: Conta excluída com sucesso!";
            break;

        default:
            echo "erro: Ação inválida.";
    }
} catch (Exception $e) {
    echo "erro: Erro interno no servidor.";
}
?>
