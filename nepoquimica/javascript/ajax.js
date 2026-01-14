document.addEventListener("DOMContentLoaded", () => {

  // ====================== CADASTRO ======================
  const formCadastro = document.getElementById("formCadastro");
  const msgCadastro = document.getElementById("cadastroMsg");

  formCadastro.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(formCadastro);

    try {
      const response = await fetch("backend/usuarioCadastro.php", {
        method: "POST",
        body: formData
      });

      const result = await response.text().then(r => r.trim().toLowerCase());
      msgCadastro.className = "msg";

      if (result.includes("sucesso")) {
        msgCadastro.classList.add("sucesso");
        msgCadastro.textContent = "Usuário cadastrado com sucesso!";
        formCadastro.reset(); // limpa apenas se deu certo
      }
      else if (result.includes("email_existente")) {
        msgCadastro.classList.add("erro");
        msgCadastro.textContent = "Este e-mail já está em uso!";
      }
      else if (result.includes("campos_vazios")) {
        msgCadastro.classList.add("aviso");
        msgCadastro.textContent = "Preencha todos os campos!";
      }
      else {
        msgCadastro.classList.add("erro");
        msgCadastro.textContent = "Erro ao cadastrar. Tente novamente.";
      }

    } catch (error) {
      msgCadastro.className = "msg erro";
      msgCadastro.textContent = "Erro inesperado. Tente novamente mais tarde.";
    }
  });

  // ====================== LOGIN ======================
  const formLogin = document.getElementById("formLogin");
  const msgLogin = document.getElementById("loginMsg");

  formLogin.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(formLogin);

    try {
      const response = await fetch("backend/login.php", {
        method: "POST",
        body: formData
      });

      const result = await response.text().then(r => r.trim().toLowerCase());
      msgLogin.className = "msg";

      if (result.includes("sucesso")) {
        msgLogin.classList.add("sucesso");
        msgLogin.textContent = "Login bem-sucedido! Redirecionando...";
        setTimeout(() => window.location.href = "home.php", 800);
      }
      else if (result.includes("usuario_inexistente")) {
        msgLogin.classList.add("erro");
        msgLogin.textContent = "E-mail não encontrado!";
      }
      else if (result.includes("senha_incorreta")) {
        msgLogin.classList.add("erro");
        msgLogin.textContent = "Senha incorreta!";
      }
      else if (result.includes("campos_vazios")) {
        msgLogin.classList.add("aviso");
        msgLogin.textContent = "Preencha todos os campos!";
      }
      else {
        msgLogin.classList.add("erro");
        msgLogin.textContent = "Erro ao efetuar login. Tente novamente.";
      }

    } catch (error) {
      msgLogin.className = "msg erro";
      msgLogin.textContent = "Erro inesperado. Verifique sua conexão.";
    }
  });
});
