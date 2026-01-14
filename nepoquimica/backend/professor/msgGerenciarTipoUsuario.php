<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['tipo_usuario'] != 'professor') {
    echo "erro: Acesso negado.";
    exit;
}

include "../conexao.php";

$id = $_POST['idUsuario'] ?? null;
$novo_tipo = $_POST['novo_tipo'] ?? null;

if (!$id || !$novo_tipo) {
    echo "erro: Dados incompletos.";
    exit;
}

try {
    $stmt = $conexao->prepare("UPDATE usuario SET tipoUsuario = :tipo WHERE idUsuario = :id");
    $stmt->bindParam(':tipo', $novo_tipo);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo "ok: Tipo de usuário atualizado com sucesso!";
} catch (Exception $e) {
    echo "erro: Falha ao atualizar o tipo de usuário.";
}
?>
