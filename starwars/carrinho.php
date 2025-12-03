<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Carrinho Imperial</title>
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
</header>

<script>
  // Controle do dropdown
  document.getElementById('logoDropdown').addEventListener('click', function(e) {
    if (e.target.closest('.dropdown-menu')) return;
    
    const dropdown = this.querySelector('.dropdown-menu');
    dropdown.classList.toggle('show-dropdown');
  });

  document.addEventListener('click', function(e) {
    if (!e.target.closest('#logoDropdown')) {
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
    dropdown.classList.remove('show-dropdown');
    });
    }
  });
</script>

<!-- Conteúdo do Carrinho -->
<main class="carrinho-container">
  <h1>SUA NAVE DE COMPRAS IMPERIAL</h1>

  <section class="carrinho-itens" id="carrinhoItens">
    <!-- Os itens serão carregados dinamicamente via JavaScript -->
  </section>

  <section class="carrinho-resumo">
  <div class="resumo-totais">
    <div class="linha-total">
      <span>Subtotal:</span>
      <span id="subtotal">₪ 0.00</span>
    </div>
  </div>

    <div class="frete">
    <p>FRETE E TOTAL DA COMPRA CALCULADOS NA PRÓXIMA PAGINA</p>
    </div>
    <button class="finalizar" onclick="finalizarCompra()">
      <a href="compra.php" style="text-decoration: none; color: inherit;">FINALIZAR COMPRA</a>
    </button>
    </div>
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
// Carregar itens do carrinho ao carregar a página
document.addEventListener('DOMContentLoaded', function() {
  carregarCarrinho();
});

// Função para carregar itens do carrinho
function carregarCarrinho() {
  fetch('buscar_carrinho.php')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        exibirItensCarrinho(data.itens);
        calcularTotal();
      } else {
        console.error('Erro ao carregar carrinho:', data.message);
      }
    })
    .catch(error => {
      console.error('Erro:', error);
    });
}

function exibirItensCarrinho(itens) {
  const container = document.getElementById('carrinhoItens');
  
  if (itens.length === 0) {
    container.innerHTML = '<p style="text-align: center; color: #fff;">Seu carrinho está vazio</p>';
    return;
  }
  
  container.innerHTML = '';
  
  itens.forEach(item => {
    const itemDiv = document.createElement('div');
    itemDiv.className = 'item-carrinho';
    itemDiv.innerHTML = `
      <img src="${item.imagem}" alt="${item.nome}" />
      <div class="item-info">
        <h3>${item.nome}</h3>
        <p>₪ ${parseFloat(item.preco).toFixed(2)}</p>
        <div class="quantidade-controls">
          <button onclick="alterarQuantidade(${item.idProduto}, -1)">-</button>
          <input type="text" value="${item.quantidadeProduto}" readonly />
          <button onclick="alterarQuantidade(${item.idProduto}, 1)">+</button>
        </div>
      </div>
      <button class="item-remover" onclick="removerItem(${item.idProduto})">REMOVER DA NAVE</button>
    `;
    container.appendChild(itemDiv);
  });
}

function alterarQuantidade(idProduto, mudanca) {
  const itemDiv = event.target.closest('.item-carrinho');
  const input = itemDiv.querySelector('input[type="text"]');
  let quantidadeAtual = parseInt(input.value);
  let novaQuantidade = quantidadeAtual + mudanca;
  
  if (novaQuantidade < 1) return;
  
  const formData = new FormData();
  formData.append('acao', 'atualizar');
  formData.append('idProduto', idProduto);
  formData.append('quantidade', novaQuantidade);
  
  fetch('atualizar_carrinho.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      carregarCarrinho();
    } else {
      console.error('Erro ao atualizar:', data.message);
    }
  })
  .catch(error => {
    console.error('Erro:', error);
  });
  carregarCarrinho(); 
}

function removerItem(idProduto) {
  if (!confirm('Tem certeza que deseja remover este item da nave?')) {
    return;
  }
  
  const formData = new FormData();
  formData.append('acao', 'remover');
  formData.append('idProduto', idProduto);
  
  fetch('atualizar_carrinho.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      carregarCarrinho(); 
    } else {
      console.error('Erro ao remover:', data.message);
    }
  })
  .catch(error => {
    console.error('Erro:', error);
  });
  carregarCarrinho(); 
}

// Função para calcular total (corrigida)
function calcularTotal() {
  fetch('buscar_carrinho.php')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        let subtotal = 0;
        data.itens.forEach(item => {
          subtotal += parseFloat(item.preco) * parseInt(item.quantidadeProduto);
        });
        
        // Atualizar elementos se existirem
        const subtotalElement = document.getElementById('subtotal');
        
        if (subtotalElement) subtotalElement.textContent = `₪ ${subtotal.toFixed(2)}`;
      }
      
    })
    .catch(error => {
      console.error('Erro ao calcular total:', error);
    });
}


function finalizarCompra() {
  window.location.href = 'compra.php';
}


</script>
</body>
</html>