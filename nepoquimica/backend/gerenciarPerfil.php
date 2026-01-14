<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}
include "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Perfil - NepoQuímica</title>
    <link rel="stylesheet" href="../css/quimica.css">
</head>
<body>

<header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
    <h1 class="section-title">Meu Perfil</h1>
    <p>Gerencie suas informações e senha.</p>
    <br>
    <a href="../home.php" class="neural-btn">Voltar</a>
</header>

<main>
    <section class="glass-card" style="max-width:600px; margin:20px auto; text-align:center; padding:20px;">
        <div id="mensagem"></div>

        <h2 class="section-title" style="margin-bottom:15px;">Dados Pessoais</h2>
        <form id="form-perfil">
            <input type="hidden" name="acao" value="atualizar">
            <br>
            <input type="text" name="nome" placeholder="Nome completo" value="<?php echo htmlspecialchars($_SESSION['nome']); ?>" class="glass-input" required> <br><br>
            <input type="email" name="email" placeholder="E-mail" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" class="glass-input" required>
            <br>
            <br>
            <button type="submit" class="neural-btn">Salvar Alterações</button>
        </form>

        <hr style="margin:30px 0; border:1px solid rgba(255,255,255,0.1);">

        <h2 class="section-title" style="margin-bottom:15px;">Alterar Senha</h2>
        <form id="form-senha">
            <input type="hidden" name="acao" value="senha">
            <br>
            <input type="password" name="nova_senha" placeholder="Nova senha" class="glass-input" required> <br><br>
            <input type="password" name="confirmar_senha" placeholder="Confirmar nova senha" class="glass-input" required>
            <br>
            <br>
            <button type="submit" class="neural-btn">Alterar Senha</button>
        </form>

        <hr style="margin:30px 0; border:1px solid rgba(255,255,255,0.1);">

        <form id="form-excluir">
            <input type="hidden" name="acao" value="excluir">
            <button type="submit" class="neural-btn" style="background:rgba(255,0,80,0.3); border-color:rgba(255,0,80,0.4);">
                Excluir Conta
            </button>
        </form>
    </section>
</main>

<script>
// função para mostrar mensagem visual
function mostrarMensagem(tipo, texto) {
    const msg = document.getElementById('mensagem');
    msg.innerHTML = `<div class="msg ${tipo}">${texto}</div>`;
    msg.scrollIntoView({behavior: "smooth"});
}

// função genérica para enviar formulários via AJAX
function enviarFormulario(formId) {
    const form = document.getElementById(formId);
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const dados = new FormData(form);

        fetch('msgPerfil.php', {
            method: 'POST',
            body: dados
        })
        .then(resp => resp.text())
        .then(resposta => {
            if (resposta.startsWith("ok:")) {
                mostrarMensagem("sucesso", resposta.replace("ok:", ""));
                if (formId === "form-excluir") {
                    setTimeout(() => window.location.href = "../index.php#contact", 2000);
                }
            } else if (resposta.startsWith("erro:")) {
                mostrarMensagem("erro", resposta.replace("erro:", ""));
            } else {
                mostrarMensagem("erro", "Erro desconhecido.");
            }
        })
        .catch(() => {
            mostrarMensagem("erro", "Falha ao conectar com o servidor.");
        });
    });
}

enviarFormulario('form-perfil');
enviarFormulario('form-senha');
enviarFormulario('form-excluir');
</script>

<style>
.msg {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    color: #fff;
    font-weight: 500;
}
.msg.sucesso { background: rgba(0,255,150,0.3); border: 1px solid rgba(0,255,150,0.5); }
.msg.erro { background: rgba(255,0,80,0.3); border: 1px solid rgba(255,0,80,0.5); }
</style>

</body>
</html>
