<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Painel de Controle Imperial</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <style>
    /* Força o espaçamento superior para evitar sobreposição do header fixo */
    .admin-container {
      padding-top: 120px !important;
      margin-top: 0 !important;
    }
    
    /* Ajustes responsivos */
    @media (max-width: 768px) {
      .admin-container {
        padding-top: 100px !important;
      }
    }
    
    @media (max-width: 480px) {
      .admin-container {
        padding-top: 90px !important;
      }
    }
  </style>
</head>

<body class="admin-body">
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

  <main class="admin-container">
    <!-- Seção de Gestão de Produtos -->
    <section class="management-section">
    <h2 class="section-title">GESTÃO DE ARMAMENTOS IMPERIAIS</h2>
    
    <div class="tabs">
    <button class="tab-btn active" onclick="openTab('produto-cadastrar')">Adicionar Produto</button>
    <button class="tab-btn" onclick="openTab('produto-editar')">Editar Produto</button>
    <button class="tab-btn" onclick="openTab('produto-remover')">Remover Produto</button>
    </div>
    
    <!-- Adicionar Produto -->
    <div id="produto-cadastrar" class="tab-content active">
    <form id="form-add-produto">
    <div class="form-group">
    <label for="produto-nome">Nome do Produto:</label>
    <input type="text" id="produto-nome" required>
    </div>
    
    <div class="form-group">
    <label for="produto-preco">Preço (₪):</label>
    <input type="number" id="produto-preco" step="0.01" required>
    </div>
    
    <div class="form-group">
    <label for="produto-descricao">Descrição:</label>
    <textarea id="produto-descricao" rows="4" required></textarea>
    </div>
    
    <div class="form-group">
    <label for="produto-imagem">URL da Imagem:</label>
    <input type="url" id="produto-imagem" required>
    </div>
    
    <button type="submit" class="admin-btn add">CADASTRAR PRODUTO</button>
    </form>
    </div>
    
    <!-- Editar Produto -->
    <div id="produto-editar" class="tab-content">
    <form id="form-edit-produto">
    <div class="form-group">
    <label for="edit-produto-id">ID do Produto:</label>
    <input type="text" id="edit-produto-id" required>
    <button type="button" class="admin-btn" onclick="buscarProduto()">BUSCAR</button>
    </div>
    
    <div class="form-group">
    <label for="edit-produto-nome">Nome do Produto:</label>
    <input type="text" id="edit-produto-nome" disabled required>
    </div>
    
    <div class="form-group">
    <label for="edit-produto-preco">Preço (₪):</label>
    <input type="number" id="edit-produto-preco" step="0.01" disabled required>
    </div>
    
    <div class="form-group">
    <label for="edit-produto-descricao">Descrição:</label>
    <textarea id="edit-produto-descricao" rows="4" disabled required></textarea>
    </div>
    
    <div class="form-group">
    <label for="edit-produto-imagem">URL da Imagem:</label>
    <input type="url" id="edit-produto-imagem" disabled required>
    </div>
    
    <button type="submit" class="admin-btn edit" disabled>ATUALIZAR PRODUTO</button>
    </form>
    </div>
    
    <!-- Remover Produto -->
    <div id="produto-remover" class="tab-content">
    <form id="form-remove-produto">
    <div class="form-group">
    <label for="remove-produto-id">ID do Produto:</label>
    <input type="text" id="remove-produto-id" required>
    <button type="button" class="admin-btn" onclick="buscarProdutoRemover()">BUSCAR</button>
    </div>
    
    <div id="produto-info" class="produto-info" style="display: none;">
    <h3 id="remove-produto-nome"></h3>
    <p>Preço: <span id="remove-produto-preco"></span></p>
    <p>Tem certeza que deseja remover este produto do sistema imperial?</p>
    <button type="submit" class="admin-btn remove">CONFIRMAR REMOÇÃO</button>
    </div>
    </form>
    </div>
    </section>
    
    <!-- Seção de Gestão de Usuários -->
    <section class="management-section">
    <h2 class="section-title">GESTÃO DE RECRUTAS IMPERIAIS</h2>
    
    <div class="tabs">
    <button class="tab-btn active" onclick="openTab('usuario-cadastrar')">Adicionar Recruta</button>
    <button class="tab-btn" onclick="openTab('usuario-editar')">Editar Recruta</button>
    <button class="tab-btn" onclick="openTab('usuario-remover')">Remover Recruta</button>
    </div>
    
    <!-- Adicionar Usuário -->
    <div id="usuario-cadastrar" class="tab-content active">
    <form id="form-add-usuario">
    <div class="form-group">
    <label for="usuario-nome">Nome:</label>
    <input type="text" id="usuario-nome" required>
    </div>
    
    <div class="form-group">
    <label for="usuario-email">Email Imperial:</label>
    <input type="email" id="usuario-email" required>
    </div>
    
    <div class="form-group">
    <label for="usuario-senha">Senha:</label>
    <input type="password" id="usuario-senha" required>
    </div>
    
    <div class="form-group">
    <label for="usuario-admin">Tipo de Usuário:</label>
    <select id="usuario-admin" required>
    <option value="0">Recruta</option>
    <option value="1">Administrador</option>
    </select>
    </div>
    
    <button type="submit" class="admin-btn add">CADASTRAR RECRUTA</button>
    </form>
    </div>
    
    <!-- Editar Usuário -->
    <div id="usuario-editar" class="tab-content">
    <form id="form-edit-usuario">
    <div class="form-group">
    <label for="edit-usuario-id">ID do Recruta:</label>
    <input type="text" id="edit-usuario-id" required>
    <button type="button" class="admin-btn" onclick="buscarUsuario()">BUSCAR</button>
    </div>
    
    <div class="form-group">
    <label for="edit-usuario-nome">Nome:</label>
    <input type="text" id="edit-usuario-nome" disabled required>
    </div>
    
    <div class="form-group">
    <label for="edit-usuario-email">Email Imperial:</label>
    <input type="email" id="edit-usuario-email" disabled required>
    </div>
    
    <div class="form-group">
    <label for="edit-usuario-senha">Nova Senha (deixe em branco para manter):</label>
    <input type="password" id="edit-usuario-senha" disabled>
    </div>
    
    <div class="form-group">
    <label for="edit-usuario-admin">Tipo de Usuário:</label>
    <select id="edit-usuario-admin" disabled required>
    <option value="0">Recruta</option>
    <option value="1">Administrador</option>
    </select>
    </div>
    
    <button type="submit" class="admin-btn edit" disabled>ATUALIZAR RECRUTA</button>
    </form>
    </div>
    
    <!-- Remover Usuário -->
    <div id="usuario-remover" class="tab-content">
    <form id="form-remove-usuario">
    <div class="form-group">
    <label for="remove-usuario-id">ID do Recruta:</label>
    <input type="text" id="remove-usuario-id" required>
    <button type="button" class="admin-btn" onclick="buscarUsuarioRemover()">BUSCAR</button>
    </div>
    
    <div id="usuario-info" class="usuario-info" style="display: none;">
    <h3 id="remove-usuario-nome"></h3>
    <p>Email: <span id="remove-usuario-email"></span></p>
    <p>Tipo: <span id="remove-usuario-tipo"></span></p>
    <p>Tem certeza que deseja remover este recruta dos registros imperiais?</p>
    <button type="submit" class="admin-btn remove">CONFIRMAR REMOÇÃO</button>
    </div>
    </form>
    </div>
    </section>

    <div class="logout-container">
    <button id="logout-bottom" class="admin-btn remove">
    <a href="index.php" style="text-decoration: none; color: inherit;">
    SAIR DO SISTEMA
    </a>
    </button>
    </div>
  </main>

  <footer class="admin-footer">
    <p>Sistema de Gestão Imperial &copy; 2025 | Todos os direitos reservados ao Império Galáctico</p>
  </footer>

  <script>
    // CONTROLE DO DROPDOWN DO HEADER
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
    });

    // FUNÇÃO PARA ALTERNAR ENTRE ABAS
    function openTab(tabName) {
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => content.classList.remove('active'));
    
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => button.classList.remove('active'));
    
    const targetTab = document.getElementById(tabName);
    if (targetTab) {
    targetTab.classList.add('active');
    event.currentTarget.classList.add('active');
    }
    }

    // FUNÇÕES DE BUSCA PARA PRODUTOS
    function buscarProduto() {
    const produtoId = document.getElementById('edit-produto-id').value;
    if (!produtoId) {
        alert('Por favor, insira o ID do produto');
        return;
    }
    
    const formData = new FormData();
    formData.append('type', 'produto');
    formData.append('action', 'get');
    formData.append('id', produtoId);
    
    fetch('admin_operations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Log da resposta bruta para debug
        return response.text().then(text => {
            console.log('Resposta bruta:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Erro ao fazer parse do JSON:', e);
                console.error('Texto recebido:', text);
                throw new Error('Resposta inválida do servidor');
            }
        });
    })
    .then(data => {
        console.log('Dados processados:', data);
        
        if (data.success) {
            const inputs = document.querySelectorAll('#form-edit-produto input:not(#edit-produto-id), #form-edit-produto textarea, #form-edit-produto button[type="submit"]');
            inputs.forEach(input => input.disabled = false);
            
            document.getElementById('edit-produto-nome').value = data.data.nome;
            document.getElementById('edit-produto-preco').value = data.data.preco;
            document.getElementById('edit-produto-descricao').value = data.data.descricao;
            document.getElementById('edit-produto-imagem').value = data.data.imagem;
            
            alert('Produto encontrado e carregado com sucesso!');
        } else {
            alert(data.message || 'Erro desconhecido');
        }
    })
    .catch(error => {
        console.error('Erro detalhado:', error);
        alert('Erro ao buscar produto: ' + error.message);
    });
}

function buscarProdutoRemover() {
    const produtoId = document.getElementById('remove-produto-id').value;
    if (!produtoId) {
        alert('Por favor, insira o ID do produto');
        return;
    }
    
    const formData = new FormData();
    formData.append('type', 'produto');
    formData.append('action', 'get');
    formData.append('id', produtoId);
    
    fetch('admin_operations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Resposta recebida:', data); // Debug
        
        if (data.success) {
            document.getElementById('remove-produto-nome').textContent = data.data.nome;
            document.getElementById('remove-produto-preco').textContent = `₪ ${parseFloat(data.data.preco).toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
            document.getElementById('produto-info').style.display = 'block';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Erro detalhado:', error);
        alert('Erro ao buscar produto: ' + error.message);
    });
}

    // FUNÇÕES DE BUSCA PARA USUÁRIOS
    function buscarUsuario() {
    const usuarioId = document.getElementById('edit-usuario-id').value;
    if (!usuarioId) {
        alert('Por favor, insira o ID do usuário');
        return;
    }
    
    const formData = new FormData();
    formData.append('type', 'usuario');
    formData.append('action', 'get');
    formData.append('id', usuarioId);
    
    fetch('admin_operations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Resposta recebida:', data); // Debug
        
        if (data.success) {
            const inputs = document.querySelectorAll('#form-edit-usuario input:not(#edit-usuario-id), #form-edit-usuario select, #form-edit-usuario button[type="submit"]');
            inputs.forEach(input => input.disabled = false);
            
            document.getElementById('edit-usuario-nome').value = data.data.nome;
            document.getElementById('edit-usuario-email').value = data.data.email;
            document.getElementById('edit-usuario-admin').value = data.data.is_admin;
            document.getElementById('edit-usuario-senha').value = '';
            
            alert('Usuário encontrado e carregado com sucesso!');
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Erro detalhado:', error);
        alert('Erro ao buscar usuário: ' + error.message);
    });
}

function buscarUsuarioRemover() {
    const usuarioId = document.getElementById('remove-usuario-id').value;
    if (!usuarioId) {
        alert('Por favor, insira o ID do usuário');
        return;
    }
    
    const formData = new FormData();
    formData.append('type', 'usuario');
    formData.append('action', 'get');
    formData.append('id', usuarioId);
    
    fetch('admin_operations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Resposta recebida:', data); // Debug
        
        if (data.success) {
            document.getElementById('remove-usuario-nome').textContent = data.data.nome;
            document.getElementById('remove-usuario-email').textContent = data.data.email;
            document.getElementById('remove-usuario-tipo').textContent = data.data.is_admin == 1 ? 'Administrador' : 'Recruta';
            document.getElementById('usuario-info').style.display = 'block';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Erro detalhado:', error);
        alert('Erro ao buscar usuário: ' + error.message);
    });
}

    // MANIPULAÇÃO DOS FORMULÁRIOS
    document.addEventListener('DOMContentLoaded', function() {
    // Formulário de adicionar produto
    document.getElementById('form-add-produto').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'produto');
    formData.append('action', 'add');
    formData.append('nome', document.getElementById('produto-nome').value);
    formData.append('preco', document.getElementById('produto-preco').value);
    formData.append('descricao', document.getElementById('produto-descricao').value);
    formData.append('imagem', document.getElementById('produto-imagem').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao cadastrar produto');
    });
    });
    
    // Formulário de editar produto
    document.getElementById('form-edit-produto').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'produto');
    formData.append('action', 'update');
    formData.append('id', document.getElementById('edit-produto-id').value);
    formData.append('nome', document.getElementById('edit-produto-nome').value);
    formData.append('preco', document.getElementById('edit-produto-preco').value);
    formData.append('descricao', document.getElementById('edit-produto-descricao').value);
    formData.append('imagem', document.getElementById('edit-produto-imagem').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    const inputs = document.querySelectorAll('#form-edit-produto input:not(#edit-produto-id), #form-edit-produto textarea, #form-edit-produto button[type="submit"]');
    inputs.forEach(input => input.disabled = true);
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao atualizar produto');
    });
    });
    
    // Formulário de remover produto
    document.getElementById('form-remove-produto').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'produto');
    formData.append('action', 'delete');
    formData.append('id', document.getElementById('remove-produto-id').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    document.getElementById('produto-info').style.display = 'none';
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao remover produto');
    });
    });
    
    // Formulário de adicionar usuário
    document.getElementById('form-add-usuario').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'usuario');
    formData.append('action', 'add');
    formData.append('nome', document.getElementById('usuario-nome').value);
    formData.append('email', document.getElementById('usuario-email').value);
    formData.append('senha', document.getElementById('usuario-senha').value);
    formData.append('is_admin', document.getElementById('usuario-admin').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao cadastrar usuário');
    });
    });
    
    // Formulário de editar usuário
    document.getElementById('form-edit-usuario').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'usuario');
    formData.append('action', 'update');
    formData.append('id', document.getElementById('edit-usuario-id').value);
    formData.append('nome', document.getElementById('edit-usuario-nome').value);
    formData.append('email', document.getElementById('edit-usuario-email').value);
    formData.append('senha', document.getElementById('edit-usuario-senha').value);
    formData.append('is_admin', document.getElementById('edit-usuario-admin').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    const inputs = document.querySelectorAll('#form-edit-usuario input:not(#edit-usuario-id), #form-edit-usuario select, #form-edit-usuario button[type="submit"]');
    inputs.forEach(input => input.disabled = true);
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao atualizar usuário');
    });
    });
    
    // Formulário de remover usuário
    document.getElementById('form-remove-usuario').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('type', 'usuario');
    formData.append('action', 'delete');
    formData.append('id', document.getElementById('remove-usuario-id').value);
    
    fetch('admin_operations.php', {
    method: 'POST',
    body: formData
    })
    .then(response => response.json())
    .then(data => {
    alert(data.message);
    if (data.success) {
    document.getElementById('usuario-info').style.display = 'none';
    this.reset();
    }
    })
    .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao remover usuário');
    });
    });
    });
  </script>
</body>
</html>