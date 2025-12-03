// produto.php
<?php
session_start();
require_once 'config/database.php';

// Habilitar debug temporariamente
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar se foi passado um ID de produto
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erro: ID do produto não foi fornecido. <a href='catalogo.php'>Voltar ao catálogo</a>");
}

$idProduto = (int)$_GET['id'];

// Debug: mostrar o ID recebido
echo "<!-- Debug: ID do produto recebido: " . $idProduto . " -->";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        die("Erro: Não foi possível conectar ao banco de dados. <a href='catalogo.php'>Voltar ao catálogo</a>");
    }
    
    // Debug: verificar conexão
    echo "<!-- Debug: Conexão com banco estabelecida -->";
    
    // Buscar o produto no banco de dados
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$idProduto]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug: mostrar resultado da consulta
    echo "<!-- Debug: Produto encontrado: " . ($produto ? 'SIM' : 'NÃO') . " -->";
    
    // Se o produto não foi encontrado
    if (!$produto) {
            die("Erro: Produto não encontrado (ID: $idProduto). <a href='catalogo.php'>Voltar ao catálogo</a>");
        
    }
    
    // Debug: mostrar dados do produto
    echo "<!-- Debug: Nome do produto: " . htmlspecialchars($produto['nome']) . " -->";
    
} catch (PDOException $e) {
    die("Erro de banco de dados: " . $e->getMessage() . " <a href='catalogo.php'>Voltar ao catálogo</a>");
} catch (Exception $e) {
    die("Erro geral: " . $e->getMessage() . " <a href='catalogo.php'>Voltar ao catálogo</a>");
}

// Função para formatar preço
function formatarPreco($preco) {
    return number_format($preco, 2, '.', ',');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo htmlspecialchars($produto['nome']); ?> - Império Galáctico</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
</head>
<body class="catalog-body">

  <!-- Header -->
<header class="catalog-navbar">
  <div class="catalog-logo" id="logoDropdown">
    <img src="images/StarWarsWhiteLogo.png" alt="Logo Império Galáctico" />
    <div class="dropdown-menu">
      <a href="index.php">Página Inicial</a>
      <a href="catalogo.php">Catálogo Imperial</a>
      <a class="logout-btn" href="logout.php">Logout</a>
    </div>
  </div>
  
  <div class="catalog-cart">
    <a href="carrinho.php">
      <img src="images/EstrelaDaMorteLogo.webp" alt="Carrinho" />
    </a>
  </div>
</header>

<!-- Produto em destaque -->
<main class="produto-container">
  <section class="produto-destaque">
    <!-- Imagem do produto vinda do banco -->
    <div class="imagem-principal">
      <img id="imagemProduto" src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
           alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
           class="produto-imagem" />
    </div>

    <div class="info-produto">
      <h1><?php echo htmlspecialchars($produto['nome']); ?></h1>
      <p class="preco">₪ <?php echo formatarPreco($produto['preco']); ?></p>
      
      <!-- Botão para adicionar ao carrinho -->
      <button type="button" class="comprar" onclick="adicionarAoCarrinho(<?php echo $produto['id']; ?>)">
        COMPRAR DO IMPÉRIO
      </button>
    </div>
  </section>

  <section class="produto-descricao">
    <h2>ESPECIFICAÇÕES IMPERIAIS</h2>
    <div class="descricao-conteudo">
      <?php echo nl2br(htmlspecialchars($produto['descricao'])); ?>
    </div>
  </section>

  <!-- Botão para voltar ao catálogo -->
  <section class="navegacao-produto">
    <a href="catalogo.php" class="btn-voltar">← Voltar ao Catálogo Imperial</a>
  </section>
</main>

<!-- Footer -->
<footer class="catalog-footer">
  <div class="footer-content">
    <p>&copy; 2025 Império Galáctico. Todos os direitos reservados.</p>
    <ul>
      <li><a href="#">Política do Império</a></li>
      <li><a href="#">Contato com o Alto Comando</a></li>
      <li><a href="#">Termos de Dominação</a></li>
    </ul>
  </div>
</footer>

<script>
  // Controle do dropdown
  document.getElementById('logoDropdown').addEventListener('click', function(e) {
    // Evita fechar ao clicar no próprio dropdown
    if (e.target.closest('.dropdown-menu')) return;
    
    const dropdown = this.querySelector('.dropdown-menu');
    dropdown.classList.toggle('show-dropdown');
  });

  // Fecha o dropdown ao clicar em qualquer lugar fora
  document.addEventListener('click', function(e) {
    if (!e.target.closest('#logoDropdown')) {
      const dropdowns = document.querySelectorAll('.dropdown-menu');
      dropdowns.forEach(dropdown => {
        dropdown.classList.remove('show-dropdown');
      });
    }
  });

function adicionarAoCarrinho(idProduto) {
  const formData = new FormData();
  formData.append('idProduto', idProduto);
  formData.append('quantidade', 1);
  
  const button = event.target;
  const originalText = button.textContent;
  button.textContent = 'ADICIONANDO...';
  button.disabled = true;
  
  fetch('adicionar_carrinho.php', {
    method: 'POST',
    body: formData
  })
  .then(response => {
    // Verificar se a resposta é válida
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    return response.json();
  })
  .then(data => {
    if (data.success) {
      // Feedback de sucesso
      button.textContent = 'ADICIONADO!';
      button.style.backgroundColor = '#28a745';
      
      // Mostrar notificação
      mostrarNotificacao('Item adicionado ao carrinho!', 'sucesso');
      
      // Opção de ir para o carrinho ou continuar comprando
      setTimeout(() => {
        const irCarrinho = confirm('Item adicionado com sucesso! Deseja ir para o carrinho?');
        if (irCarrinho) {
          window.location.href = 'carrinho.php';
        } else {
          // Restaurar botão
          button.textContent = originalText;
          button.style.backgroundColor = '';
          button.disabled = false;
        }
      }, 1500);
    } else {
      // Verificar se é erro de login
      if (data.message && data.message.includes('não logado')) {
        alert('Você precisa estar logado para adicionar itens ao carrinho!');
        window.location.href = 'login.php';
        return;
      }
      
      // Feedback de erro
      button.textContent = 'ERRO!';
      button.style.backgroundColor = '#dc3545';
      mostrarNotificacao('Erro: ' + (data.message || 'Erro desconhecido'), 'erro');
      
      // Restaurar botão após 2 segundos
      setTimeout(() => {
        button.textContent = originalText;
        button.style.backgroundColor = '';
        button.disabled = false;
      }, 2000);
    }
  })
  .catch(error => {
    console.error('Erro:', error);
    button.textContent = 'ERRO!';
    button.style.backgroundColor = '#dc3545';
    mostrarNotificacao('Erro ao adicionar item ao carrinho', 'erro');
    
    // Restaurar botão após 2 segundos
    setTimeout(() => {
      button.textContent = originalText;
      button.style.backgroundColor = '';
      button.disabled = false;
    }, 2000);
  });
}

// Função para mostrar notificações
function mostrarNotificacao(mensagem, tipo) {
  // Criar elemento de notificação
  const notificacao = document.createElement('div');
  notificacao.className = `notificacao ${tipo}`;
  notificacao.textContent = mensagem;
  
  // Estilos da notificação
  notificacao.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    z-index: 9999;
    animation: slideIn 0.3s ease-out;
    ${tipo === 'sucesso' ? 'background-color: #28a745;' : 'background-color: #dc3545;'}
  `;
  
  // Adicionar ao body
  document.body.appendChild(notificacao);
  
  // Remover após 3 segundos
  setTimeout(() => {
    notificacao.style.animation = 'slideOut 0.3s ease-in';
    setTimeout(() => {
      if (notificacao.parentNode) {
        notificacao.parentNode.removeChild(notificacao);
      }
    }, 300);
  }, 3000);
}

// Adicionar CSS para animações das notificações
const style = document.createElement('style');
style.textContent = `
  @keyframes slideIn {
    from {
      transform: translateX(100%);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOut {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(100%);
      opacity: 0;
    }
  }
  
  .comprar:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }
  
  .comprar {
    transition: all 0.3s ease;
  }
`;
document.head.appendChild(style);
</script>

</body>
</html>