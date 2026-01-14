<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

include "backend/conexao.php";

$query = "
    SELECT m.idMaterial, m.titulo, m.descricao, m.tipo, m.conteudo, u.nome AS professor
    FROM material m
    JOIN usuario u ON m.idProfessor = u.idUsuario
    ORDER BY m.idMaterial DESC
";
$materiais = $conexao->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Materiais - NepoQuímica</title>
    <link rel="stylesheet" href="/nepoquimica/css/quimica.css">
</head>
<body>
<header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
    <h1 class="section-title">Materiais Didáticos Disponíveis</h1>
    <p>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['nome']); ?>!</p>
    <br>
    <a href="home.php" class="neural-btn">Voltar</a>
</header>

<main style="max-width:900px; margin:auto;">
    <div id="mensagem"></div>

    <?php if (count($materiais) === 0): ?>
        <section class="glass-card" style="padding:20px; text-align:center;">
            <p>Nenhum material foi enviado até o momento.</p>
        </section>
    <?php else: ?>
        <?php foreach ($materiais as $m): ?>
            <section class="glass-card" style="margin-bottom:20px; padding:20px;">
                <h2 style="margin-bottom:10px;"><?php echo htmlspecialchars($m['titulo'] ?? 'Sem Título'); ?></h2>
                <p><strong>Descrição:</strong> <?php echo nl2br(htmlspecialchars($m['descricao'])); ?></p>
                <p><strong>Tipo:</strong> <?php echo ucfirst($m['tipo']); ?></p>
                <p><em>Postado por: <?php echo htmlspecialchars($m['professor']); ?></em></p> <br>

                <?php if (!empty($m['conteudo'])): ?>
                    <?php if ($m['tipo'] == 'link'): ?>
                        <a href="<?php echo htmlspecialchars($m['conteudo']); ?>" target="_blank" class="neural-btn">Abrir Link</a>
                    <?php else: ?>
                        <a href="backend/<?php echo htmlspecialchars($m['conteudo']); ?>" download target="_blank" class="neural-btn">Baixar Arquivo</a> <br> <br>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'professor' && $_SESSION['nome'] === $m['professor']): ?>
                    <div style="margin-top:10px;">
                        <a href="backend/professor/editarMaterial.php?id=<?php echo $m['idMaterial']; ?>" class="neural-btn">Editar</a>
                        <button class="neural-btn" style="background:rgba(255,50,80,0.4);" onclick="excluirMaterial(<?php echo $m['idMaterial']; ?>)">Excluir</button>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<script>
function mostrarMensagem(tipo, texto) {
    const msg = document.getElementById('mensagem');
    msg.innerHTML = `<div class="msg ${tipo}">${texto}</div>`;
    msg.scrollIntoView({behavior: "smooth"});
    setTimeout(() => msg.innerHTML = "", 4000);
}

function excluirMaterial(id) {
    if (!confirm("Tem certeza que deseja excluir este material?")) return;

    const dados = new FormData();
    dados.append("idMaterial", id);

    fetch("backend/professor/excluirMaterial.php", {
        method: "POST",
        body: dados
    })
    .then(r => r.text())
    .then(res => {
        if (res.includes("ok:")) {
            mostrarMensagem("sucesso", "Material excluído com sucesso!");
            setTimeout(() => location.reload(), 1000);
        } else {
            mostrarMensagem("erro", res.replace("erro:", "").trim());
        }
    })
    .catch(() => mostrarMensagem("erro", "Erro ao excluir material."));
}
</script>

<style>
.msg { margin: 10px auto; padding: 10px; max-width: 600px; border-radius: 8px; text-align: center; font-weight: 500; }
.msg.sucesso { background: rgba(0,255,150,0.3); border: 1px solid rgba(0,255,150,0.5); color: white; }
.msg.erro { background: rgba(255,0,80,0.3); border: 1px solid rgba(255,0,80,0.5); color: white; }
</style>
</body>
</html>