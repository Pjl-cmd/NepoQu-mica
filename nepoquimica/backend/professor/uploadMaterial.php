<?php
session_start();
include "../conexao.php";

if ($_SESSION['tipo_usuario'] != 'professor') {
    echo "erro: Acesso negado.";
    exit;
}

$descricao = $_POST['descricao'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$conteudo = $_POST['conteudo'] ?? '';
$idProfessor = $_SESSION['id'];
$caminho = null;

// 🧩 Validação básica
if (empty($descricao) || empty($tipo) || empty($conteudo)) {
    echo "erro: Preencha todos os campos obrigatórios.";
    exit;
}

// 📎 Se for link
if ($tipo === 'link' && !empty($_POST['link'])) {
    $caminho = trim($_POST['link']);
}
// 📁 Se for arquivo
elseif (!empty($_FILES['arquivo']['name'])) {
    $pasta = "../materiais/";
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);

    $nomeArquivo = time() . "_" . basename($_FILES['arquivo']['name']);
    $destino = $pasta . $nomeArquivo;

    if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $destino)) {
        $caminho = "materiais/" . $nomeArquivo;
    } else {
        echo "erro: Falha ao enviar o arquivo.";
        exit;
    }
} else {
    echo "erro: Nenhum arquivo ou link foi informado.";
    exit;
}

// 💾 Insere no banco de dados
$stmt = $conexao->prepare("INSERT INTO material (descricao, tipo, conteudo, idProfessor) VALUES (:descricao, :tipo, :conteudo, :idProfessor)");
$stmt->bindParam(':descricao', $descricao);
$stmt->bindParam(':tipo', $tipo);
$stmt->bindParam(':conteudo', $conteudo);
$stmt->bindParam(':idProfessor', $idProfessor);

if ($stmt->execute()) {
    echo "ok: Material enviado com sucesso!";
} else {
    echo "erro: Falha ao salvar no banco de dados.";
}
?>
