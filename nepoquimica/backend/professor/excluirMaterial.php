<?php
session_start();
include "../conexao.php";

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'professor') {
    echo "erro: Acesso negado.";
    exit;
}

$id = $_POST['idMaterial'] ?? null;
if (!$id) {
    echo "erro: ID inválido.";
    exit;
}

// Verifica o dono do material
$stmt = $conexao->prepare("SELECT idProfessor, conteudo FROM material WHERE idMaterial = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$mat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mat) {
    echo "erro: Material não encontrado.";
    exit;
}
if ($mat['idProfessor'] != $_SESSION['id']) {
    echo "erro: Você só pode excluir seus próprios materiais.";
    exit;
}

// CORREÇÃO DO CAMINHO DE EXCLUSÃO
// O banco salva "materiais/nome_arquivo".
// Este script está em "backend/professor".
// O arquivo físico está em "backend/materiais".
// Então devemos voltar uma pasta (../) e concatenar o caminho do banco.
if ($mat['conteudo'] && strpos($mat['conteudo'], 'materiais/') === 0) {
    $arquivo = "../" . $mat['conteudo']; // Alterado de ../../ para ../
    if (file_exists($arquivo)) {
        unlink($arquivo);
    }
}

// Deleta do banco
$del = $conexao->prepare("DELETE FROM material WHERE idMaterial = :id");
$del->bindParam(':id', $id);
if ($del->execute()) {
    echo "ok: Material excluído com sucesso!";
} else {
    echo "erro: Falha ao excluir o material do banco.";
}
?>