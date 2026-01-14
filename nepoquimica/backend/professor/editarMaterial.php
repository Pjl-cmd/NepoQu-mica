<?php
session_start();
include "../conexao.php"; // Ajuste o caminho conforme sua estrutura real

// Verificação de segurança
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'professor') {
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID do material não fornecido.";
    exit;
}

// Busca os dados atuais do material
$stmt = $conexao->prepare("SELECT * FROM material WHERE idMaterial = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$material = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$material) {
    echo "Material não encontrado.";
    exit;
}

// Processa a atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo']; // O formulário de envio chamava de 'conteudo', mas aqui vamos padronizar
    $descricao = $_POST['descricao'];
    $tipo = $_POST['tipo'];
    
    // Atualiza apenas texto por enquanto (simples)
    $update = $conexao->prepare("UPDATE material SET titulo = :titulo, descricao = :descricao, tipo = :tipo WHERE idMaterial = :id");
    $update->bindParam(':titulo', $titulo);
    $update->bindParam(':descricao', $descricao);
    $update->bindParam(':tipo', $tipo);
    $update->bindParam(':id', $id);
    
    if ($update->execute()) {
        echo "<script>alert('Material atualizado com sucesso!'); window.location.href='../../materiais.php';</script>";
    } else {
        $erro = "Erro ao atualizar.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Material</title>
    <link rel="stylesheet" href="/nepoquimica/css/quimica.css">
</head>
<body>
    <header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
        <h1>Editar Material</h1>
        <a href="../../materiais.php" class="neural-btn">Voltar</a>
    </header>

    <main style="max-width:800px; margin:auto;">
        <section class="glass-card" style="padding:20px;">
            <form method="POST">
                <label>Descrição:</label>
                <input type="text" name="descricao" value="<?php echo htmlspecialchars($material['descricao']); ?>" class="glass-input" style="width:100%; margin:10px 0;" required>

                <label>Tipo:</label>
                <select name="tipo" class="glass-input" style="width:100%; margin:10px 0;">
                    <option value="pdf" <?php if($material['tipo'] == 'pdf') echo 'selected'; ?>>PDF</option>
                    <option value="imagem" <?php if($material['tipo'] == 'imagem') echo 'selected'; ?>>Imagem</option>
                    <option value="video" <?php if($material['tipo'] == 'video') echo 'selected'; ?>>Vídeo</option>
                    <option value="link" <?php if($material['tipo'] == 'link') echo 'selected'; ?>>Link</option>
                </select>

                <label>Conteúdo/Assunto (Título):</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($material['titulo']); ?>" class="glass-input" style="width:100%; margin:10px 0;" required>

                <button type="submit" class="neural-btn" style="width:100%; margin-top:15px;">Salvar Alterações</button>
            </form>
        </section>
    </main>
</body>
</html>