<?php
session_start();

// 🔒 Acesso restrito apenas a professores
if (!isset($_SESSION['email']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Enviar Materiais - NepoQuímica</title>
    <link rel="stylesheet" href="/nepoquimica/css/quimica.css">
</head>
<body>
<header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
    <h1 class="section-title">Envio de Materiais Didáticos</h1>
    <p>Professor(a) <?php echo htmlspecialchars($_SESSION['nome']); ?>, envie aqui novos materiais de apoio.</p>
    <br>
    <a href="../../home.php" class="neural-btn">Voltar</a>
</header>

<main style="max-width:800px; margin:auto;">
    <div id="mensagem"></div>

    <section class="glass-card" style="padding:20px;">
        <form id="formMaterial" enctype="multipart/form-data">
            <label for="descricao">Descrição do material:</label><br>
            <input type="text" name="descricao" id="descricao" class="glass-input" style="width:100%; margin:10px 0;" required>

            <label for="tipo">Tipo de material:</label><br>
            <select name="tipo" id="tipo" class="glass-input" style="width:100%; margin:10px 0;">
                <option value="pdf">PDF</option>
                <option value="imagem">Imagem</option>
                <option value="video">Vídeo</option>
                <option value="link">Link</option>
                <option value="outro">Outro</option>
            </select>

            <div id="campoArquivo">
                <label for="arquivo">Selecionar arquivo:</label><br>
                <input type="file" name="arquivo" id="arquivo" class="glass-input" style="width:100%; margin:10px 0;">
            </div>

            <div id="campoLink" style="display:none;">
                <label for="link">Inserir link:</label><br>
                <input type="url" name="link" id="link" class="glass-input" style="width:100%; margin:10px 0;">
            </div>

            <label for="conteudo">Conteúdo/Assunto:</label><br>
            <input type="text" name="conteudo" id="conteudo" class="glass-input" style="width:100%; margin:10px 0;" required>

            <button type="submit" class="neural-btn" style="width:100%; margin-top:15px;">Enviar Material</button>
        </form>
    </section>
</main>

<script>
// Alterna entre upload e link
const tipo = document.getElementById('tipo');
const campoArquivo = document.getElementById('campoArquivo');
const campoLink = document.getElementById('campoLink');

tipo.addEventListener('change', () => {
    if (tipo.value === 'link') {
        campoArquivo.style.display = 'none';
        campoLink.style.display = 'block';
    } else {
        campoArquivo.style.display = 'block';
        campoLink.style.display = 'none';
    }
});

// Envio AJAX
document.getElementById('formMaterial').addEventListener('submit', e => {
    e.preventDefault();

    const dados = new FormData(document.getElementById('formMaterial'));

    fetch('uploadMaterial.php', {
        method: 'POST',
        body: dados
    })
    .then(r => r.text())
    .then(res => {
        const msg = document.getElementById('mensagem');
        msg.innerHTML = `<div class="msg ${res.startsWith('ok:') ? 'sucesso' : 'erro'}">${res.replace(/^ok:|erro:/, '').trim()}</div>`;
        msg.scrollIntoView({behavior:'smooth'});
        setTimeout(() => msg.innerHTML = '', 4000);
        if (res.startsWith('ok:')) document.getElementById('formMaterial').reset();
    })
    .catch(() => {
        document.getElementById('mensagem').innerHTML = `<div class="msg erro">Erro ao enviar material.</div>`;
    });
});
</script>

<style>
.msg {
    margin: 10px auto;
    padding: 10px;
    max-width: 600px;
    border-radius: 8px;
    text-align: center;
    font-weight: 500;
}
.msg.sucesso { background: rgba(0,255,150,0.3); border: 1px solid rgba(0,255,150,0.5); color: white; }
.msg.erro { background: rgba(255,0,80,0.3); border: 1px solid rgba(255,0,80,0.5); color: white; }
</style>
</body>
</html>
