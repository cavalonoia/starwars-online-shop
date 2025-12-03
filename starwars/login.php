<?php
session_start();

// Redirecionar se já estiver logado
  if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['is_admin'] == 1) {
        header("Location: admin.php");
    } else {
        header("Location: catalogo.php");
    }
    exit();
  }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Imperial</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body class="login-body">
  <header class="index-header">
    <div class="header-logo">
    <a href ="index.php"><img src="images/StarWarsWhiteLogo.png" alt="Logo do Império" /></a>
    </div>
    
    <div class="header-login">
    <a href="cadastro.php" class="btn-sith">CADASTRAR-SE</a>
    </div>
  </header>

  <main class="login-container">
    <div class="login-overlay"></div>
    <div class="login-content">
    <h1 class="titulo-jedi">ACESSO RESTRITO</h1>
    <p class="subtexto">Identifique-se, Lorde Sith</p>
    
    <?php
    // Exibir mensagens de erro
    if (isset($_SESSION['error'])) {
        echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    
    // Exibir mensagens de sucesso
    if (isset($_SESSION['success'])) {
        echo '<div class="success-message">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    ?>
    
    <form class="form-login" method="POST" action="process_login.php">
    <div class="input-group">
    <input type="email" name="email" id="login-email" placeholder="Email Imperial" required>
    <span class="input-icon">✉️</span>
    </div>
    
    <div class="input-group">
    <input type="password" name="senha" id="login-senha" placeholder="Senha Secreta" required>
    <span class="input-icon">🔒</span>
    <button type="button" class="show-password">👁️</button>
    </div>
    
    <div class="login-options">
      <a>Esqueceu a senha? <br> Contate a unidade Imperial mais próxima para instruções</a>
    </div>
    
    <div class="button-group">
    <button type="submit" class="btn-login">ACESSO AUTORIZADO</button>
    <a href="index.php" class="btn-voltar">VOLTAR</a>
    </div>
    </form>
    
    <div class="register-link">
    <p>Novo recruta? <a href="cadastro.php">Aliste-se no Império</a></p>
    </div>
    </div>
  </main>

  <script>
    document.querySelector('.show-password').addEventListener('click', function() {
    const senhaInput = document.getElementById('login-senha');
    if (senhaInput.type === 'password') {
    senhaInput.type = 'text';
    this.textContent = '🙈';
    } else {
    senhaInput.type = 'password';
    this.textContent = '👁️';
    }
    });
  </script>
</body>
</html>