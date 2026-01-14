<?php
session_start();

// Tempo limite em segundos (exemplo: 600 = 10 minutos)
$tempo_limite = 600; 

if (isset($_SESSION['ultimo_acesso'])) {
    $inativo = time() - $_SESSION['ultimo_acesso'];
    if ($inativo > $tempo_limite) {
        // Expirou → destrói sessão e redireciona
        session_unset();
        session_destroy();
        header("Location: index.php?expirou=1");
        exit();
    }
}

// Atualiza o último acesso
$_SESSION['ultimo_acesso'] = time();

// Verifica se está logado
if(!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit;
}

$email = $_SESSION['email'];
$nome  = $_SESSION['nome'];

// ==========================================================
// >> LINHA ADICIONAL <<
// Obtém o tipo de usuário da sessão
$tipo_usuario = $_SESSION['tipo_usuario'];
// ==========================================================
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Home - NepoQuímica</title>
    <link rel="stylesheet" href="css/quimica.css"> </head>
<body>
    <header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
        <h1 class="section-title">Bem-vindo(a), <?php echo htmlspecialchars($nome); ?>!</h1>
        <p>Você está logado como <strong><?php echo htmlspecialchars(ucfirst($tipo_usuario)); ?></strong> com o e-mail <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
        <br>
        <a href="backend/logout.php" class="neural-btn">Sair</a>
    </header>

    <main>
        
        <?php if ($tipo_usuario == 'aluno'): ?>
        
        <section class="glass-card" style="max-width:800px; margin:20px auto; text-align:center;">
            <h2 class="section-title">Minhas Atividades</h2>
            <p>Aqui você pode ver suas notas, o calendário de provas e submeter tarefas.</p>
            <br>
            <a href="backend/gerenciarPerfil.php" class="neural-btn">Gerenciar perfil</a>
            <a href="materiais.php" class="neural-btn">Procurar materiais</a>
        </section>

        <?php elseif ($tipo_usuario == 'professor'): ?>

        <section class="glass-card" style="max-width:800px; margin:20px auto; text-align:center;">
            <h2 class="section-title">Painel do Professor</h2>
            <p>Acesso rápido às ferramentas de gestão de turmas e conteúdo.</p>
            <br>
            <a href="backend/gerenciarPerfil.php" class="neural-btn">Gerenciar perfil</a>
            <a href="backend/professor/gerenciarUsuarios.php" class="neural-btn">Gerenciar Usuários</a>
            <br>
            <br>
            <a href="backend/professor/enviarMateriais.php" class="neural-btn">Enviar Novos Materiais</a>
            <a href="materiais.php" class="neural-btn">Listagem de materiais disponíveis</a>
        </section>

        <?php else: ?>

        <section class="glass-card" style="max-width:800px; margin:20px auto; text-align:center;">
            <h2 class="section-title">Área do Usuário</h2>
            <p>Seu tipo de usuário não possui um painel de acesso definido.</p>
            <br>
            <a href="materiais.php" class="neural-btn">Ver Materiais Básicos</a>
        </section>

        <?php endif; ?>
        
    </main>
</body>
</html>

<!--
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Home - NepoQuímica</title>
    <link rel="stylesheet" href="css/quimica.css"> // integra o CSS -->
<!--</head>
<body>
    <header class="glass-card" style="text-align:center; margin:40px auto; max-width:800px;">
        <h1 class="section-title">Bem-vindo(a), <php /*echo htmlspecialchars($nome); ?>!</h1>
        <p>Você está logado com o e-mail <strong> <php /*echo htmlspecialchars($email); ?></strong>.</p>
        <br>
        <a href="backend/logout.php" class="neural-btn">Sair</a>
    </header>

    <main>
        <section class="glass-card" style="max-width:800px; margin:20px auto; text-align:center;">
            <h2 class="section-title">Área do Usuário</h2>
            <p>Aqui você pode acessar os materiais disponíveis.</p>
            <br>
            <a href="materiais.php" class="neural-btn">Ver Materiais</a>
        </section>
    </main>
</body>
</html>-->
