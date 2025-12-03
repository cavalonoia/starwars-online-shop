<?php
// cadastro.php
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

// Recuperar dados do formulário se houver erro
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : array();
unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro Imperial</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body class="cadastro-body">
  <header class="index-header">
    <div class="header-logo">
      <a href="index.php"><img src="images/StarWarsWhiteLogo.png" alt="Logo do Império" /></a>
    </div>
    
    <div class="header-login">
      <a href="login.php" class="btn-sith">JÁ SOU SITH</a>
    </div>
  </header>

  <main class="cadastro-container">
    <div class="cadastro-overlay"></div>
    <div class="cadastro-content">
      <h1 class="titulo-jedi">RECRUTAMENTO IMPERIAL</h1>
      <p class="subtexto">Preencha seus dados para servir ao Império</p>
      
      <?php
      // Exibir mensagens de erro
      if (isset($_SESSION['errors'])) {
          echo '<div class="error-messages">';
          foreach ($_SESSION['errors'] as $error) {
              echo '<div class="error-message">' . $error . '</div>';
          }
          echo '</div>';
          unset($_SESSION['errors']);
      }
      
      // Exibir mensagens de sucesso
      if (isset($_SESSION['success'])) {
          echo '<div class="success-message">' . $_SESSION['success'] . '</div>';
          unset($_SESSION['success']);
      }
      ?>
      
      <form class="form-cadastro" method="POST" action="process_cadastro.php">
        <div class="input-group">
          <input type="text" name="nome" id="nome" placeholder="Nome Completo" 
                 value="<?php echo isset($form_data['nome']) ? htmlspecialchars($form_data['nome']) : ''; ?>" required>
          <span class="input-icon">👤</span>
        </div>
        
        <div class="input-group">
          <input type="email" name="email" id="email" placeholder="Email Imperial" 
                 value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>" required>
          <span class="input-icon">✉️</span>
        </div>
        
        <div class="input-group">
          <input type="password" name="senha" id="senha" placeholder="Senha Secreta (mín. 4 caracteres)" required>
          <span class="input-icon">🔒</span>
          <button type="button" class="show-password">👁️</button>
        </div>
  
        <div class="button-group">
          <button type="submit" class="btn-cadastrar">ALISTAR-SE</button>
          <a href="index.php" class="btn-voltar">VOLTAR</a>
        </div>
      </form>
      
      <div class="register-link">
        <p>Já é um Sith? <a href="login.php">Faça login aqui</a></p>
      </div>
    </div>
  </main>

  <script>
    // Mostrar/esconder senha
    document.querySelector('.show-password').addEventListener('click', function() {
      const senhaInput = document.getElementById('senha');
      if (senhaInput.type === 'password') {
        senhaInput.type = 'text';
        this.textContent = '🙈';
      } else {
        senhaInput.type = 'password';
        this.textContent = '👁️';
      }
    });

    // Validação do formulário antes do envio
    document.querySelector('.form-cadastro').addEventListener('submit', function(e) {
      const senha = document.getElementById('senha').value;
      
      if (senha.length < 4) {
        e.preventDefault();
        alert('A senha deve ter pelo menos 4 caracteres!');
        return false;
      }
    });
  </script>
</body>
</html>