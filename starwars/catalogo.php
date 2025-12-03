<?php
if (!file_exists('config/database.php')) {
    die("Erro: Arquivo de configuração do banco de dados não encontrado.");
}

require_once 'config/database.php';
session_start();
$database = new Database();
$pdo = $database->getConnection();

if (!$pdo) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}

try {
    $stmt = $pdo->prepare("SELECT * FROM produtos ORDER BY nome ASC");
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar produtos: " . $e->getMessage());
}

function formatarPreco($preco) {
    return number_format($preco, 2, ',', '.');
}

function truncarTexto($texto, $limite = 100) {
    if (strlen($texto) <= $limite) {
        return $texto;
    }
    return substr($texto, 0, $limite) . '...';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Catálogo Imperial - Império Galáctico</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
</head>
<body class="catalog-body">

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

<style>

  /* Estilos para o carrossel */
  .carrossel-container {
    width: 100%;
    position: relative;
    margin: 20px 0;
    overflow: hidden;
    height: 400px;
    border-bottom: 2px solid crimson;
  }

  .carrossel {
    display: flex;
    transition: transform 0.5s ease-in-out;
    height: 100%;
  }

  .carrossel-slide {
    min-width: 100%;
    height: 100%;
    position: relative;
  }

  .carrossel-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }

  .slide-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 30px;
    color: white;
  }

  .slide-overlay h2 {
    color: #d4af37;
    font-size: 2rem;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
  }

  .slide-overlay p {
    font-size: 1.2rem;
    max-width: 600px;
    margin-bottom: 20px;
  }

  .slide-btn {
    background-color: #9e0b0f;
    color: white;
    border: 2px solid #d4af37;
    padding: 10px 20px;
    font-family: 'Orbitron', sans-serif;
    cursor: pointer;
    transition: all 0.3s;
  }

  .slide-btn:hover {
    background-color: #d4af37;
    color: #9e0b0f;
  }

  .carrossel-nav {
    position: absolute;
    top: 50%;
    width: 100%;
    display: flex;
    justify-content: space-between;
    transform: translateY(-50%);
    z-index: 10;
  }

  .carrossel-nav button {
    background-color: rgba(0,0,0,0.5);
    color: white;
    border: none;
    width: 40px;
    height: 60px;
    font-size: 1.5rem;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .carrossel-nav button:hover {
    background-color: rgba(0,0,0,0.8);
  }

  .carrossel-indicators {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
  }

  .indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .indicator.active {
    background-color: crimson;
  }

  /* Estilos para o filtro de preço */
  .filtro-container {
    background-color: #1a1a1a;
    border: 1px solid #333;
    border-radius: 12px;
    padding: 20px;
    margin: 40px 40px 20px;
    box-shadow: 0 0 8px rgba(0,0,0,0.3);
  }

  .filtro-titulo {
    color: #d4af37;
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 1.2rem;
    border-bottom: 1px solid crimson;
    padding-bottom: 8px;
  }

  .filtro-opcoes {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }

  .filtro-radio {
    display: none;
  }

  .filtro-radio + label {
    display: inline-block;
    padding: 8px 16px;
    background-color: #111;
    color: #ccc;
    border: 1px solid #333;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s;
  }

  .filtro-radio:checked + label {
    background-color: #9e0b0f;
    color: white;
    border-color: #d4af37;
  }

  .filtro-radio + label:hover {
    background-color: #222;
  }

  /* Estilo para cards clicáveis */
  .product-card {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
  }

  /* Estilo para mobile */
  @media (max-width: 768px) {
    .carrossel-container {
      height: 300px;
    }
    
    .slide-overlay {
      padding: 15px;
    }
    
    .slide-overlay h2 {
      font-size: 1.5rem;
    }
    
    .slide-overlay p {
      font-size: 1rem;
    }
    
    .filtro-container {
      margin: 20px 20px 10px;
    }
    
    .filtro-opcoes {
      flex-direction: column;
    }
    
    .filtro-radio + label {
      width: 100%;
      text-align: center;
    }
  }
</style>

<!-- Carrossel de Destaques -->
<div class="carrossel-container">
  <div class="carrossel">
    <!-- Slide 1 - Lançamentos -->
    <div class="carrossel-slide">
      <img src="images/StormtrooperWP.jpg" alt="Novos Lançamentos">
      <div class="slide-overlay">
        <h2>NOVOS LANÇAMENTOS IMPERIAIS</h2>
        <p>Descubra as mais recentes armas e equipamentos para sua coleção Sith</p>
      </div>
    </div>
    
    <!-- Slide 2 - Promoções -->
    <div class="carrossel-slide">
      <img src="images/DeathStar.jpg" alt="Promoções Especiais">
      <div class="slide-overlay">
        <h2>PROMOÇÕES DO IMPÉRIO</h2>
        <p>Equipamentos selecionados com descontos especiais para leais servos do Império</p>
      </div>
    </div>
    
    <!-- Slide 3 - Colecionáveis -->
    <div class="carrossel-slide">
      <img src="images/imperioBG2.jpg" alt="Itens Colecionáveis">
      <div class="slide-overlay">
        <h2>COLECIONÁVEIS EXCLUSIVOS</h2>
        <p>Adquira peças raras e edições limitadas da frota imperial</p>
      </div>
    </div>
  </div>
  
  <!-- Navegação do carrossel -->
  <div class="carrossel-nav">
    <button>&#10094;</button>
    <button>&#10095;</button>
  </div>
  
  <!-- Indicadores -->
  <div class="carrossel-indicators">
    <div class="indicator active"></div>
    <div class="indicator"></div>
    <div class="indicator"></div>
  </div>
</div>

<div class="filtro-container">
  <h3 class="filtro-titulo">Filtrar por Preço</h3>
  <div class="filtro-opcoes">
    <input type="radio" name="filtro-preco" id="filtro-todos" class="filtro-radio" checked>
    <label for="filtro-todos">Todos</label>
    
    <input type="radio" name="filtro-preco" id="filtro-ate1000" class="filtro-radio">
    <label for="filtro-ate1000">Até ₪ 1000</label>
    
    <input type="radio" name="filtro-preco" id="filtro-1001a2000" class="filtro-radio">
    <label for="filtro-1001a2000">₪ 1001 - ₪ 2000</label>
    
    <input type="radio" name="filtro-preco" id="filtro-2001a3000" class="filtro-radio">
    <label for="filtro-2001a3000">₪ 2001 - ₪ 3000</label>
    
    <input type="radio" name="filtro-preco" id="filtro-acima3000" class="filtro-radio">
    <label for="filtro-acima3000">Acima de ₪ 3000</label>
  </div>
  <br>
  <h3 class="filtro-titulo">Filtrar por Nome</h3>
  <div class="catalog-search">
    <input type="text" id="searchInput" placeholder="Buscar produtos imperiais..." />
</div>
</div>

<main class="catalog-container">
  <h1 class="catalog-title">ARSENAL IMPERIAL</h1>
  
  <?php if (empty($produtos)): ?>
    <div class="no-products">
      <h2>Nenhum produto disponível no momento</h2>
      <p>O Império está reabastecendo seu arsenal. Volte em breve!</p>
    </div>
  <?php else: ?>
    <div class="products-grid" id="productsGrid">
      <?php foreach ($produtos as $produto): ?>
      <div class="product-card" 
          data-name="<?php echo strtolower($produto['nome']); ?>"
          data-preco="<?php echo $produto['preco']; ?>"
          onclick="window.location.href='produto.php?id=<?php echo $produto['id']; ?>'">
          <div class="product-image">
            <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
                 alt="<?php echo htmlspecialchars($produto['nome']); ?>" />
          </div>
          
          <div class="product-info">
            <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
            <p class="product-price">₪ <?php echo formatarPreco($produto['preco']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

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

// /c:/xampp/htdocs/starwars/catalogo.php
<script>
// Controle do dropdown
document.addEventListener('DOMContentLoaded', function() {
  const logoDropdown = document.getElementById('logoDropdown');
  
  if (logoDropdown) {
    logoDropdown.addEventListener('click', function(e) {
      if (e.target.closest('.dropdown-menu')) return;
      
      const dropdown = this.querySelector('.dropdown-menu');
      if (dropdown) {
        dropdown.classList.toggle('show-dropdown');
      }
    });
  }

  document.addEventListener('click', function(e) {
    if (!e.target.closest('#logoDropdown')) {
      const dropdowns = document.querySelectorAll('.dropdown-menu');
      dropdowns.forEach(dropdown => {
        dropdown.classList.remove('show-dropdown');
      });
    }
  });

  // Controle do carrossel
  const carrossel = document.querySelector('.carrossel');
  const slides = document.querySelectorAll('.carrossel-slide');
  const indicators = document.querySelectorAll('.indicator');
  const totalSlides = slides.length;
  let currentIndex = 0;
  let intervalId;

  if (carrossel && slides.length > 0) {
    // Função para atualizar o carrossel
    function updateCarrossel() {
      carrossel.style.transform = `translateX(-${currentIndex * 100}%)`;
      
      // Atualiza indicadores
      indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentIndex);
      });
    }

    // Navegação automática
    function startAutoPlay() {
      intervalId = setInterval(() => {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarrossel();
      }, 5000);
    }

    // Inicia o carrossel
    startAutoPlay();

    // Botões de navegação
    const navButtons = document.querySelectorAll('.carrossel-nav button');
    if (navButtons.length >= 2) {
      navButtons[0].addEventListener('click', () => {
        clearInterval(intervalId);
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateCarrossel();
        startAutoPlay();
      });

      navButtons[1].addEventListener('click', () => {
        clearInterval(intervalId);
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarrossel();
        startAutoPlay();
      });
    }

    // Indicadores
    indicators.forEach((indicator, index) => {
      indicator.addEventListener('click', () => {
        clearInterval(intervalId);
        currentIndex = index;
        updateCarrossel();
        startAutoPlay();
      });
    });

    // Pausa o carrossel quando o mouse está sobre ele
    const carrosselContainer = document.querySelector('.carrossel-container');
    if (carrosselContainer) {
      carrosselContainer.addEventListener('mouseenter', () => {
        clearInterval(intervalId);
      });

      carrosselContainer.addEventListener('mouseleave', () => {
        startAutoPlay();
      });
    }
  }

  // CONFIGURAÇÃO DOS EVENT LISTENERS PARA OS FILTROS - ADICIONADO
  const filtroRadios = document.querySelectorAll('input[name="filtro-preco"]');
  filtroRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      aplicarFiltros();
    });
  });
});

// FUNÇÃO UNIFICADA PARA FILTRAR PRODUTOS - CORRIGIDA
function aplicarFiltros() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const filtroSelecionado = document.querySelector('input[name="filtro-preco"]:checked');
    
    // Verifica se existe um filtro selecionado
    if (!filtroSelecionado) return;
    
    const filtroId = filtroSelecionado.id;
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const productName = card.getAttribute('data-name');
        const preco = parseFloat(card.getAttribute('data-preco'));
        
        // Verifica se passa no filtro de busca
        const passaBusca = productName.includes(searchTerm);
        
        // Verifica se passa no filtro de preço
        let passaPreco = false;
        switch(filtroId) {
            case 'filtro-todos':
                passaPreco = true;
                break;
            case 'filtro-ate1000':
                passaPreco = preco <= 1000;
                break;
            case 'filtro-1001a2000':
                passaPreco = preco >= 1001 && preco <= 2000;
                break;
            case 'filtro-2001a3000':
                passaPreco = preco >= 2001 && preco <= 3000;
                break;
            case 'filtro-acima3000':
                passaPreco = preco > 3000;
                break;
        }
        
        card.style.display = (passaBusca && passaPreco) ? 'block' : 'none';
    });
}

document.getElementById('searchInput').addEventListener('input', function() {
    aplicarFiltros();
});

function filtrarPorPreco() {
    aplicarFiltros();
}


</script>

</body>
</html>