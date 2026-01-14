<?php

$status = $_REQUEST['status'];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepoquímica</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;900&family=Exo+2:wght@300;400;500;600;700&family=Audiowide&display=swap" rel="stylesheet">
    <link href="css/quimica.css" rel="stylesheet">
    
<!--

Tooplate 2139 Neural Portfolio

https://www.tooplate.com/view/2139-neural-portfolio

Free HTML CSS Template

-->

</head>


<body>
    <canvas id="neural-bg"></canvas>

    <nav id="navbar">
        <div class="nav-container">
            <a href="#home" class="logo-container">
                <!--<svg class="logo-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">-->
                    <!-- Núcleo -->
                    <!--<circle cx="50" cy="50" r="8" fill="#00ffff"/>-->
  
                    <!-- Órbitas -->
                    <!--<ellipse cx="50" cy="50" rx="35" ry="10" stroke="#00ffff" stroke-width="2" fill="none"/>
                    <ellipse cx="50" cy="50" rx="35" ry="10" stroke="#ff00ff" stroke-width="2" fill="none" transform="rotate(60 50 50)"/>
                    <ellipse cx="50" cy="50" rx="35" ry="10" stroke="#ffff00" stroke-width="2" fill="none" transform="rotate(-60 50 50)"/>
                </svg>-->

                <svg class="logo-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <!-- Núcleo -->
                <circle cx="50" cy="50" r="10" fill="#7c3aed"/>
                <circle cx="50" cy="50" r="6" fill="#f59e0b" opacity="0.6"/>

                <!-- Orbitas (níveis de energia) -->
                <circle id="orb1" cx="50" cy="50" r="20" fill="none" stroke="#8b5cf6" stroke-width="0.5" opacity="0.4"/>
                <circle id="orb2" cx="50" cy="50" r="30" fill="none" stroke="#8b5cf6" stroke-width="0.5" opacity="0.4"/>
                <circle id="orb3" cx="50" cy="50" r="40" fill="none" stroke="#8b5cf6" stroke-width="0.5" opacity="0.4"/>

                <!-- Definição das trilhas -->
                <path id="path1" d="M50,30 A20,20 0 1,1 49.9,30" fill="none"/>
                <path id="path2" d="M50,20 A30,30 0 1,1 49.9,20" fill="none"/>
                <path id="path3" d="M50,10 A40,40 0 1,1 49.9,10" fill="none"/>

                <!-- Elétrons -->
                <circle r="2.4" fill="#39FF88">
                    <animateMotion dur="6s" repeatCount="indefinite" rotate="auto">
                    <mpath xlink:href="#path1"/>
                    </animateMotion>
                </circle>

                <circle r="2.4" fill="#39FF88">
                    <animateMotion dur="10s" repeatCount="indefinite" rotate="auto">
                    <mpath xlink:href="#path2"/>
                    </animateMotion>
                </circle>

                <circle r="2.4" fill="#39FF88">
                    <animateMotion dur="14s" repeatCount="indefinite" rotate="auto">
                    <mpath xlink:href="#path3"/>
                    </animateMotion>
                </circle>
                </svg>


                <span class="logo-text">NEPOQUÍMICA</span>
            </a>
            
            <div class="mobile-menu-toggle" id="mobile-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <div class="nav-menu" id="nav-menu">
                <ul>
                    <li><a href="#home">INÍCIO</a></li>
                    <li><a href="#about">SOBRE</a></li>
                    <li><a href="#projects">CONTEÚDOS</a></li>
                    <li><a href="#contact">CADASTRO</a></li>
                    <li><a href="#login">LOGIN</a></li>
                    <li><a href="#skills">SISTEMA</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="glitch" data-text="CONTEÚDOS DE QUÍMICA">CONTEÚDOS DE QUÍMICA</h1>
            <p class="subtitle">CEFET-MG - Campus IX - Nepomuceno</p>
        </div>
        <a href="#about" class="scroll-btn">
            <div class="scroll-btn-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 13l5 5 5-5M7 6l5 5 5-5"/>
                </svg>
            </div>
        </a>
    </section>

    <!--<section id="about" class="fade-in">
        <h2 class="section-title">SOBRE</h2>
        <div class="about-section">
            <div class="about-hero glass-card">
                <h3>Materia didático de Química</h3>
                <p class="about-description">Fábio Augusto</p>
            </div>
            <div class="about-grid">
                <div class="about-card glass-card">
                    <span class="about-card-icon">📘</span>
                    <h4>XXXXXXXXXX</h4>
                    <p>XXXXXXXXXXXXX</p>
                </div>
                <div class="about-card glass-card">
                    <span class="about-card-icon">🧪</span>
                    <h4>XXXXXXXXX</h4>
                    <p>XXXXXXXXXXXXXXXX</p>
                </div>
                <div class="about-grid">
                    <div class="about-card glass-card">
                        <span class="about-card-icon">🎯</span>
                        <h4>XXXXXXXXXXXX</h4>
                        <p>XXXXXXXXXXXXXXXXXX</p>
                    </div>
                </div>
                <div class="achievements glass-card">
                    <div class="achievement-item">
                        <div class="achievement-number">50+</div>
                        <div class="achievement-label">Materiais</div>
                    </div>
                    <div class="achievement-item">
                            <div class="achievement-number">30</div>
                            <div class="achievement-label">Áreas</div>
                        </div>
                        <div class="achievement-item">
                            <div class="achievement-number">3</div>
                            <div class="achievement-label">Anos</div>
                        </div>
                </div>
            </div>
        </div>        
    </section>-->

    <!--</section>-->

    
        <section class="fade-in" id="about">
            <h2 class="section-title">SOBRE</h2>
            <div class="about-section">
                <div class="about-hero glass-card">
                    <h3>Material didático de Química</h3>
                        <p class="about-description">Este site tem como objetivo disponibilizar material didático de Química voltado para 
                                                    os cursos técnicos integrados do CEFET-MG - Campus Nepomuceno. O site e seu conteúdo 
                                                    foi desenvolvido pelas docentes de Química do Departamento de Formação Geral do Campus 
                                                    Nepomuceno, Juliana Alvarenga Alves Girardelli e Priscila Ferreira de Sales Amaral, em 
                                                    conjunto com o discente do curso técnico em Redes de Computadores, Fábio Augusto de 
                                                    Faria Pedroso.</p>
                </div>
                <div class="about-grid">
                    <div class="about-card glass-card">
                        <span class="about-card-icon">📘</span>
                        <h4>Fábio Augusto de Faria Pedroso</h4>
                        <p>Aluno do 3° ano do curso ténico integrado em Redes de Computadores do CEFET-MG - Campus Nepomuceno.</p>
                    </div>
                    <div class="about-card glass-card">
                        <span class="about-card-icon">🧪</span>
                        <h4>Juliana Alvarenga Alves Girardelli</h4>
                        <p>Licenciada em Química pela Universidade Federal de Lavras. Possui Mestrado e Doutorado em Ciência dos Alimentos pela Universidade Federal de Lavras. Professora de Química do CEFET-MG - Campus Nepomuceno.</p>
                    </div>
                    <div class="about-card glass-card">
                        <span class="about-card-icon">🎯</span>
                        <h4>Priscila Ferreira de Sales Amaral</h4>
                        <p>Licenciada em Química pela Universidade Federal de Lavras. Possui Mestrado e Doutorado em Agroquímica pela Universidade Federal de Lavras. Professora de Química do CEFET-MG - Campus Nepomuceno.</p>
                    </div>
                </div>
                    <div class="achievements glass-card">
                        <div class="achievement-item">
                            <div class="achievement-number">XX</div>
                            <div class="achievement-label">Materiais didáticos</div>
                        </div>
                        <div class="achievement-item">
                            <div class="achievement-number">XX</div>
                            <div class="achievement-label">Listas de exercícios</div>
                        </div>
                        <div class="achievement-item">
                            <div class="achievement-number">XX</div>
                            <div class="achievement-label">Atividades experimentais</div>
                        </div>
                    </div>
            </div>
        </section>


    <!-- QQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQ -->

    <!--<section id="about" class="fade-in">
        <h2 class="section-title">SOBRE</h2>
        <div class="about-container">
            <div class="about-image">
                <div class="profile-img-wrapper">
                    <div class="profile-img">
                        <span>IX</span>
                    </div>
                </div>
            </div>
            <div class="about-content">
                <h3>Material didático de Química</h3>
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
                    Este site tem como objetivo disponibilizar material didático de Química voltado para 
                    os cursos técnicos integrados do CEFET-MG - Campus Nepomuceno. O site e seu conteúdo 
                    foi desenvolvido pelas docentes de Química do Departamento de Formação Geral, a Dra. 
                    Juliana Alvarenga Alves Girardelli e a Dra. Priscila Ferreira de Sales Amaral, em 
                    conjunto com o aluno do curso técnico em Redes de Computadores, Fábio Augusto de 
                    Faria Pedroso.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-secondary);">
                    O site têm materiais didáticos referentes aos 3 anos do ensino médio, englobando todos
                    os conteúdos da ementa de Química da instituição. Os materiais estão organizados por 
                    tema. No menu ao topo da página é possível localizar os materiais na aba "CONTEÚDOS".
                </p>
                <div class="about-stats">
                    <div class="stat-card">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Materiais</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">30</div>
                        <div class="stat-label">Áreas</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">3</div>
                        <div class="stat-label">Anos</div>
                    </div>
                </div>
            </div>
        </div>
    </section>-->

    <!--<section id="projects" class="fade-in">
        <h2 class="section-title">CONTEÚDOS</h2>
        <div class="projects-grid">
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--primary);">A Ciência Química</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--secondary);">Diversidade dos Materiais</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--accent);">Modelos Atômicos e Estrutura Atômica</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--primary);">A Química dos Elementos</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--secondary);">Ligações Químicas</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--accent);">Funções Inorgânicas: Óxidos, Hidróxidos, Ácidos e Sais</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--primary);">Reações Químicas</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
            <div class="glass-card project-card" onclick="window.location.href='pagina1.html';">
                <h3 style="color: var(--secondary);">Grandezas Químicas</h3>
                <p style="color: var(--text-secondary);">- Textos teóricos<br> - Listas de exercícios<br> - Videoaulas</p>
            </div>
        </div>
    </section>-->

    <section id="projects" class="section">
        <h2 class="section-title">CONTEÚDOS</h2>

        <!-- Abas -->
        <div class="contents-tabs">
            <button class="tab-button active" data-tab="tab1">Estrutura da Matéria</button>
            <button class="tab-button" data-tab="tab2">Transformações</button>
            <button class="tab-button" data-tab="tab3">Eletroquímica</button>
            <button class="tab-button" data-tab="tab4">Química Orgânica</button>
        </div>

        <!-- Conteúdo da Aba 1 -->
        <div class="tab-content active" id="tab1">
            <div class="contents-grid">
            <div class="contents-card glass-card">
                <h4>Átomo</h4>
                <p>Estrutura fundamental, prótons, nêutrons e elétrons.</p>
            </div>
            <div class="contents-card glass-card">
                <h4>Tabela Periódica</h4>
                <p>Classificação dos elementos e periodicidade.</p>
            </div>
            </div>
        </div>

        <!-- Conteúdo da Aba 2 -->
        <div class="tab-content" id="tab2">
            <div class="contents-grid">
            <div class="contents-card glass-card">
                <h4>Reações Químicas</h4>
                <p>Tipos de reações e seus mecanismos.</p>
            </div>
            <div class="contents-card glass-card">
                <h4>Estequiometria</h4>
                <p>Cálculos químicos envolvendo reagentes e produtos.</p>
            </div>
            </div>
        </div>

        <!-- Conteúdo da Aba 3 -->
        <div class="tab-content" id="tab3">
            <div class="contents-grid">
            <div class="contents-card glass-card">
                <h4>Pilhas</h4>
                <p>Funcionamento das pilhas e correntes elétricas.</p>
            </div>
            <div class="contents-card glass-card">
                <h4>Eletrólise</h4>
                <p>Processos eletroquímicos e aplicações industriais.</p>
            </div>
            </div>
        </div>

        <!-- Conteúdo da Aba 4 -->
        <div class="tab-content" id="tab4">
            <div class="contents-grid">
            <div class="contents-card glass-card">
                <h4>Funções Orgânicas</h4>
                <p>Principais grupos funcionais e nomenclatura.</p>
            </div>
            <div class="contents-card glass-card">
                <h4>Reações Orgânicas</h4>
                <p>Principais mecanismos e aplicações no cotidiano.</p>
            </div>
            </div>
        </div>
    </section>

    <!-- Formulário de Cadastro -->
    <section id="contact">


    <h2 class="section-title">CADASTRO</h2>
    <form id="formCadastro" class="contact-form glass-card">
        <div class="form-group">
            <input type="text" name="nome" placeholder="Nome completo" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="E-mail" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Senha" required>
        </div>
        <button type="submit" class="neural-btn">Cadastrar</button>
    </form>
    <div id="cadastroMsg"></div>

    <?php
if (
    isset($_GET['status'], $_GET['origem']) &&
    $_GET['status'] === 'acesso-negado' &&
    $_GET['origem'] === 'cadastro'
) {
    echo '
    <div class="msg erro">
        <p>Acesso negado! Faça cadastro no formulário de cadastro da página inicial.</p>
    </div>';
}
?>



    </section>

    <!--<section id="contact" class="fade-in">
            <h2 class="section-title">CADASTRO</h2>
            <form class="contact-form glass-card" action="backend/usuarioCadastro.php" method="post" >
                <div class="form-group">
                    <input type="text" name ="nome" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name ="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name = "senha" placeholder="Your Password" required>
                    
                </div>
                <div class="form-group">
           
                <button type="submit" class="neural-btn">Cadastrar</button>
            </form>
            

    </section> -->

    <!-- Formulário de Login -->
    <section id="login" class="fade-in">
    <h2 class="section-title">LOGIN</h2>
    <form id="formLogin" class="contact-form glass-card">
        <div class="form-group">
            <input type="email" name="email" placeholder="E-mail" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Senha" required>
        </div>
        <button type="submit" class="neural-btn">Logar</button>
    </form>
    <div id="loginMsg"></div>

<?php
if (
    isset($_GET['status'], $_GET['origem']) &&
    $_GET['status'] === 'acesso-negado' &&
    $_GET['origem'] === 'login'
) {
    echo '
    <div class="msg erro">
        <p>Acesso negado! Faça login pelo formulário de login da página inicial.</p>
    </div>';
}
?>


    </section>

    


    <!--<section id="login" class="fade-in">
        <h2 class="section-title">LOGIN</h2>
        <form class="contact-form glass-card" action="backend/login.php" method="POST">
            
            <div class="form-group">
                <input type="email" name = "email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <input type="password" name = "senha" placeholder="Your Password" required>
                
            </div>
            <button type="submit" class="neural-btn">Logar</button>
        </form>
       

    </section>-->


    <section id="skills" class="fade-in">
        <h2 class="section-title">SISTEMA</h2>
        <div class="skills-container">
            <div class="skill-node">
                <span>HTML5</span>
            </div>
            <div class="skill-node">
                <span>CSS3</span>
            </div>
            <div class="skill-node">
                <span>JavaScript</span>
            </div>
            <div class="skill-node">
                <span>PHP</span>
            </div>
            <div class="skill-node">
                <span>SQL</span>
            </div>
            <!--<div class="skill-node">
                <span>Three.js</span>
            </div>-->
        </div>
    </section>

    <!--<section id="contact" class="fade-in">
        <h2 class="section-title">CADASTRO</h2>
        <form class="contact-form glass-card">
            <div class="form-group">
                <input type="text" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="neural-btn">SEND MESSAGE</button>
        </form>
    </section>

    <section id="contact" class="fade-in">
        <h2 class="section-title">LOGIN</h2>
        <form class="contact-form glass-card">
            <div class="form-group">
                <input type="text" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="neural-btn">SEND MESSAGE</button>
        </form>
    </section>-->
    

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Navegação</h3>
                <ul>
                    <li><a href="#home">Início</a></li>
                    <li><a href="#about">Sobre</a></li>
                    <li><a href="#projects">Conteúdos</a></li>
                    <li><a href="#contact">Cadastro</a></li>
                    <li><a href="#login">Login</a></li>
                    <li><a href="#skills">Sistema</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Desenvolvedores</h3>
                <ul>
                    <li><a href="http://lattes.cnpq.br/5988738827545766">David Marques Alves de Jesus</a></li>
                    <li><a href="http://lattes.cnpq.br/9253747258898326">Fábio Augusto de Faria Pedroso</a></li>
                    <li><a href="http://lattes.cnpq.br/5243230296515836">Juliana Alvarenga Alves Girardelli</a></li>
                    <li><a href="http://lattes.cnpq.br/4826999848494424">Paulo de Oliveira Lima Júnior</a></li>
                    <li><a href="http://lattes.cnpq.br/1577809067615493">Priscila Ferreira de Sales Amaral</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contatos</h3>
                <p style="color: var(--text-secondary); margin-bottom: 10px;">
                    Contate-nos através do link abaixo
                </p>
                <!--<div class="social-links">
                    <a href="#" aria-label="GitHub">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="LinkedIn">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Twitter">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.954 4.569c-.885.389-1.83.654-2.825.775 1.014-.611 1.794-1.574 2.163-2.723-.951.555-2.005.959-3.127 1.184-.896-.959-2.173-1.559-3.591-1.559-2.717 0-4.92 2.203-4.92 4.917 0 .39.045.765.127 1.124C7.691 8.094 4.066 6.13 1.64 3.161c-.427.722-.666 1.561-.666 2.475 0 1.71.87 3.213 2.188 4.096-.807-.026-1.566-.248-2.228-.616v.061c0 2.385 1.693 4.374 3.946 4.827-.413.111-.849.171-1.296.171-.314 0-.615-.03-.916-.086.631 1.953 2.445 3.377 4.604 3.417-1.68 1.319-3.809 2.105-6.102 2.105-.39 0-.779-.023-1.17-.067 2.189 1.394 4.768 2.209 7.557 2.209 9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63.961-.689 1.8-1.56 2.46-2.548l-.047-.02z"/>
                        </svg>
                    </a>
                </div>-->
                <div class="social-links">
            <a href="mailto:fabioaugustopedroso@yahoo.com" aria-label="E-mail Pessoal">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </a>
        </div>

            </div>
        </div>

        <!-- Template original fornecido por Tooplate. Alterações personalizadas feitas neste projeto. -->

        
        <div class="footer-bottom">
            <p>&copy; 2025 Neural Network Portfolio. All rights reserved. Provided by <a href="https://www.tooplate.com" rel="nofollow noopener">Tooplate</a></p>
        </div>
    </footer>
<script src="javascript/quimica.js"></script>

    <script src="javascript/ajax.js"></script>

</body>
</html>