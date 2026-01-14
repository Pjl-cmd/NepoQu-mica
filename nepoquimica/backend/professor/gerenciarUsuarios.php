<?php
session_start();

// 🔒 Permitir acesso apenas a professores
if (!isset($_SESSION['email']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: ../index.php");
    exit;
}

include "../conexao.php";

$usuarios = $conexao->query("SELECT idUsuario, nome, email, tipoUsuario FROM usuario ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários - NepoQuímica</title>
    <link rel="stylesheet" href="/nepoquimica/css/quimica.css">
</head>
<body>
<header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
    <h1 class="section-title">Gerenciamento de Usuários</h1>
    <p>Bem-vindo(a), Professor(a) <?php echo htmlspecialchars($_SESSION['nome']); ?>.</p>
    <br>
    <a href="../../home.php" class="neural-btn">Voltar</a>
</header>

<main style="max-width:1000px; margin:auto;">
    <div id="mensagem" style="text-align:center; margin-bottom:15px;"></div>

    <!-- 🔍 Filtros e busca -->
    <div class="glass-card" style="padding:15px; text-align:center; margin-bottom:15px; display:flex; flex-wrap:wrap; justify-content:center; gap:15px; align-items:center;">
        <div>
            <label for="filtroTipo" style="margin-right:8px;">Filtrar por tipo:</label>
            <select id="filtroTipo" class="glass-input" style="min-width:160px; padding:6px;">
                <option value="todos">Todos</option>
                <option value="aluno">Apenas Alunos</option>
                <option value="professor">Apenas Professores</option>
            </select>
        </div>
        <div>
            <label for="buscaNome" style="margin-right:8px;">Buscar por nome:</label>
            <input type="text" id="buscaNome" class="glass-input" placeholder="Digite um nome..." style="min-width:250px; padding:6px;">
        </div>
    </div>

    <section class="glass-card" style="padding:20px; overflow-x:auto;">
        <table id="tabelaUsuarios" style="width:100%; max-width:1100px; margin:auto; border-collapse:collapse; table-layout:auto;">
            <thead>
                <tr style="text-align:left; border-bottom:1px solid rgba(255,255,255,0.1); cursor:pointer;">
                    <th style="min-width:60px; padding:10px;" data-col="idUsuario">ID ⬍</th>
                    <th style="min-width:220px; padding:10px;" data-col="nome">Nome ⬍</th>
                    <th style="min-width:250px; padding:10px;">Email</th>
                    <th style="min-width:130px; padding:10px;">Tipo</th>
                    <th style="min-width:160px; padding:10px;">Ação</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr id="linha-<?php echo $u['idUsuario']; ?>" style="border-bottom:1px solid rgba(255,255,255,0.05);">
                    <td style="padding:10px;"><?php echo $u['idUsuario']; ?></td>
                    <td style="padding:10px;"><?php echo htmlspecialchars($u['nome']); ?></td>
                    <td style="padding:10px;"><?php echo htmlspecialchars($u['email']); ?></td>
                    <td style="padding:10px;" id="tipo-<?php echo $u['idUsuario']; ?>"><?php echo ucfirst($u['tipoUsuario']); ?></td>
                    <td style="padding:10px;">
                        <form class="form-tipo" data-id="<?php echo $u['idUsuario']; ?>" style="display:inline;">
                            <select name="novo_tipo" class="glass-input" style="margin-right:5px;">
                                <option value="aluno" <?php if($u['tipoUsuario']=='aluno') echo 'selected'; ?>>Aluno</option>
                                <option value="professor" <?php if($u['tipoUsuario']=='professor') echo 'selected'; ?>>Professor</option>
                            </select>
                            <button type="submit" class="neural-btn" style="padding:4px 10px;">Salvar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
// 🟩 Mensagens dinâmicas
function mostrarMensagem(tipo, texto) {
    const msg = document.getElementById('mensagem');
    if (!msg) return;
    msg.innerHTML = `<div class="msg ${tipo}">${texto}</div>`;
    msg.style.opacity = '1';
    msg.scrollIntoView({ behavior: "smooth", block: "center" });

    setTimeout(() => {
        msg.style.transition = 'opacity 0.5s ease';
        msg.style.opacity = '0';
        setTimeout(() => msg.innerHTML = '', 500);
    }, 3000);
}

// 🔄 Atualização do tipo via AJAX
document.querySelectorAll('.form-tipo').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        const idUsuario = form.dataset.id;
        const novo_tipo = form.querySelector('select').value;

        const dados = new FormData();
        dados.append('idUsuario', idUsuario);
        dados.append('novo_tipo', novo_tipo);

        fetch('msgGerenciarTipoUsuario.php', {
            method: 'POST',
            body: dados
        })
        .then(r => r.text())
        .then(res => {
            if (res.startsWith('ok:')) {
                mostrarMensagem('sucesso', res.replace('ok:', '').trim());
                document.getElementById('tipo-' + idUsuario).innerText =
                    novo_tipo.charAt(0).toUpperCase() + novo_tipo.slice(1);
            } else {
                mostrarMensagem('erro', res.replace('erro:', '').trim());
            }
        })
        .catch(() => mostrarMensagem('erro', 'Erro na comunicação com o servidor.'));
    });
});

// 🔍 Busca + Filtro combinados
const filtroSelect = document.getElementById('filtroTipo');
const campoBusca = document.getElementById('buscaNome');

function aplicarFiltros() {
    const filtro = filtroSelect.value.toLowerCase();
    const busca = campoBusca.value.toLowerCase();
    const linhas = document.querySelectorAll('#tabelaUsuarios tbody tr');

    linhas.forEach(linha => {
        const tipo = linha.querySelector('td[id^="tipo-"]').innerText.toLowerCase();
        const nome = linha.children[1].innerText.toLowerCase();

        const correspondeTipo = (filtro === 'todos' || tipo === filtro);
        const correspondeBusca = nome.includes(busca);

        linha.style.display = (correspondeTipo && correspondeBusca) ? '' : 'none';
    });
}

filtroSelect.addEventListener('change', aplicarFiltros);
campoBusca.addEventListener('input', aplicarFiltros);

// 🔽 Ordenação por ID e Nome
document.querySelectorAll('th[data-col]').forEach(th => {
    th.addEventListener('click', () => {
        const tabela = document.getElementById('tabelaUsuarios');
        const tbody = tabela.querySelector('tbody');
        const linhas = Array.from(tbody.querySelectorAll('tr'));
        const colIndex = Array.from(th.parentNode.children).indexOf(th);
        const asc = !th.classList.contains('asc');

        linhas.sort((a, b) => {
            let valA = a.children[colIndex].innerText.trim().toLowerCase();
            let valB = b.children[colIndex].innerText.trim().toLowerCase();

            if (!isNaN(valA) && !isNaN(valB)) {
                return asc ? valA - valB : valB - valA;
            }
            return asc ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });

        tbody.innerHTML = '';
        linhas.forEach(l => tbody.appendChild(l));

        document.querySelectorAll('th[data-col]').forEach(thx => thx.classList.remove('asc', 'desc'));
        th.classList.add(asc ? 'asc' : 'desc');
    });
});
</script>

<style>
.msg {
    margin: 10px auto;
    padding: 10px 20px;
    max-width: 600px;
    border-radius: 8px;
    text-align: center;
    font-weight: 500;
}
.msg.sucesso {
    background: rgba(0,255,150,0.3);
    border: 1px solid rgba(0,255,150,0.5);
    color: white;
}
.msg.erro {
    background: rgba(255,0,80,0.3);
    border: 1px solid rgba(255,0,80,0.5);
    color: white;
}
</style>

</body>
</html>
