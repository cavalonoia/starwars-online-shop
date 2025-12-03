<?php
session_start();

if (!isset($_SESSION['user_id'])){
  header('Location:: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Finalizar Serviço ao Império</title>
  <link rel="stylesheet" href="style.css">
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
</script>

  <!-- Checkout -->
  <main class="checkout-container">
    <h1>FINALIZAR SERVIÇO AO IMPÉRIO</h1>

<!-- Resumo do Pedido -->
<section class="resumo-pedido">
  <h2>Resumo do Pedido</h2>
  <div id="itensResumo">
    <!-- Os itens serão carregados dinamicamente -->
    <div class="loading-resumo">
    <p>🔄 Carregando itens da nave...</p>
    </div>
  </div>
  
  <!-- Totais do resumo -->
  <div class="resumo-totais-checkout">
    <div class="linha-total total-final">
    <span>Total:</span>
    <span id="totalCheckout">₪ 0.00</span>
    </div>
  </div>
</section>
    <section class="endereco-entrega">
    <h2>DESTINO DA MISSÃO</h2>
    <form id="formEndereco">
    <div class="linha">
    <input type="text" id="cep" placeholder="CEP (apenas números)" maxlength="9" />
    <button type="button" id="btnBuscarCep" onclick="buscarCEP()">BUSCAR</button>
    </div>
    <input type="text" id="rua" placeholder="Rua" readonly />
    <input type="text" id="numero" placeholder="Número" />
    <input type="text" id="complemento" placeholder="Complemento" />
    <input type="text" id="bairro" placeholder="Bairro" readonly />
    <input type="text" id="cidade" placeholder="Cidade" readonly />
    <input type="text" id="estado" placeholder="Estado" readonly />
    </form>
    
    <div class="endereco-confirmado" id="enderecoConfirmado" style="display: none;">
    <p id="textoEnderecoConfirmado">Endereço confirmado: <span id="enderecoCompleto"></span></p>
    </div>
    
    <!-- Indicador de carregamento -->
    <div class="loading-cep" id="loadingCep" style="display: none;">
    <p>🔍 Consultando base de dados Imperial...</p>
    </div>
    
    <!-- Mensagem de erro -->
    <div class="erro-cep" id="erroCep" style="display: none;">
    <p>⚠️ CEP não encontrado nos registros do Império. Verifique e tente novamente.</p>
    </div>
    </section>

    <!-- Pagamento -->
    <section class="pagamento-opcoes">
    <h2>RECURSOS IMPERIAIS DE PAGAMENTO</h2>
    <div class="metodos">
    <label><input type="radio" name="pagamento" value="credito" checked> Cartão de Crédito</label>
    <label><input type="radio" name="pagamento" value="debito"> Cartão de Débito</label>
    <label><input type="radio" name="pagamento" value="pix"> PIX</label>
    </div>

    <form id="formCredito" class="form-pagamento">
    <input type="text" placeholder="Nome no Cartão">
    <input type="text" placeholder="Número do Cartão">
    <div class="linha">
    <input type="text" placeholder="Validade (MM/AA)">
    <input type="text" placeholder="CVV">
    </div>
    <select id="parcelasSelect">
    <option value="1">1x de ₪ 0.00</option>
    </select>
    </form>

    <form id="formDebito" class="form-pagamento hidden">
    <input type="text" placeholder="Nome no Cartão">
    <input type="text" placeholder="Número do Cartão">
    <div class="linha">
    <input type="text" placeholder="Validade (MM/AA)">
    <input type="text" placeholder="CVV">
    </div>
    </form>

    <form id="formPix" class="form-pagamento hidden">
    <input type="text" placeholder="CPF">
    <p>O QR Code será gerado após confirmação.</p>
    </form>
    </section>

    <!-- Resumo Final -->
    <section class="resumo-final">
    <h2>RESUMO DA ORDEM IMPERIAL</h2>
    <p>Subtotal: <span id="subtotalFinal">₪ 0.00</span></p>
    <p>Frete: <span id="freteFinal">A calcular</span></p>
    <h3>TOTAL: <span id="totalFinal">₪ 0.00</span></h3>
    <button onclick="confirmarMissao()">CONFIRMAR MISSÃO</button>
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
// Variáveis globais
let totalCompra = 0;
let freteCalculado = 0;
let enderecoConfirmadoViaCep = false;

// Inicialização quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
  carregarResumo();
  configurarValidacoesPagamento();
  configurarTrocaFormularios();
  configurarEventosRadio(); // Adicionar esta linha
});


// ADICIONAR esta função que estava faltando
function configurarEventosRadio() {
  const radioButtons = document.querySelectorAll('input[name="pagamento"]');
  radioButtons.forEach(radio => {
    radio.addEventListener('change', atualizarFormaPagamento);
  });
}

// Função para carregar resumo do pedido
function carregarResumo() {
  fetch('buscar_carrinho.php')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        exibirResumoItens(data.itens);
        calcularTotaisCheckout(data.itens);
      } else {
        console.error('Erro ao carregar resumo:', data.message);
        document.getElementById('itensResumo').innerHTML = 
          '<p style="color: #ff4444; text-align: center;">Erro ao carregar itens do carrinho</p>';
      }
    })
    .catch(error => {
      console.error('Erro:', error);
      document.getElementById('itensResumo').innerHTML = 
        '<p style="color: #ff4444; text-align: center;">Erro de conexão</p>';
    });
}

// Função para exibir itens no resumo
function exibirResumoItens(itens) {
  const container = document.getElementById('itensResumo');
  
  if (itens.length === 0) {
    container.innerHTML = '<p style="text-align: center; color: #fff;">Carrinho vazio</p>';
    return;
  }
  
  container.innerHTML = '';
  
  itens.forEach(item => {
    const itemDiv = document.createElement('div');
    itemDiv.className = 'pedido-item';
    itemDiv.innerHTML = `
      <img src="${item.imagem}" alt="${item.nome}">
      <div class="info">
        <p>${item.nome}</p>
        <p>${item.quantidadeProduto}x - ₪ ${(parseFloat(item.preco) * parseInt(item.quantidadeProduto)).toFixed(2)}</p>
      </div>
    `;
    container.appendChild(itemDiv);
  });
}

// Função para calcular totais do checkout
function calcularTotaisCheckout(itens) {
  let subtotal = 0;
  
  itens.forEach(item => {
    subtotal += parseFloat(item.preco) * parseInt(item.quantidadeProduto);
  });
  
  totalCompra = subtotal;
  atualizarTotais();
}

// Função para atualizar totais na tela
function atualizarTotais() {
  const totalFinalValue = totalCompra + freteCalculado;
  
  const totalCheckoutElement = document.getElementById('totalCheckout');
  const subtotalFinalElement = document.getElementById('subtotalFinal');
  const totalFinalElement = document.getElementById('totalFinal');
  
  if (totalCheckoutElement) {
    totalCheckoutElement.textContent = `₪ ${totalCompra.toFixed(2)}`;
  }
  
  if (subtotalFinalElement) {
    subtotalFinalElement.textContent = `₪ ${totalCompra.toFixed(2)}`;
  }
  
  if (totalFinalElement) {
    totalFinalElement.textContent = `₪ ${totalFinalValue.toFixed(2)}`;
  }
  
  atualizarParcelas(totalFinalValue);
}

// Função para atualizar opções de parcelamento
function atualizarParcelas(valor) {
  const select = document.getElementById('parcelasSelect');
  if (!select || valor <= 0) return;
  
  select.innerHTML = '';
  
  for (let i = 1; i <= 12; i++) {
    const valorParcela = valor / i;
    const option = document.createElement('option');
    option.value = i;
    option.textContent = `${i}x de ₪ ${valorParcela.toFixed(2)}`;
    select.appendChild(option);
  }
}

// Configurar troca entre formulários de pagamento
function configurarTrocaFormularios() {
  const radioButtons = document.querySelectorAll('input[name="pagamento"]');
  const forms = {
    credito: document.getElementById('formCredito'),
    debito: document.getElementById('formDebito'),
    pix: document.getElementById('formPix')
  };

  radioButtons.forEach(radio => {
    radio.addEventListener('change', function() {
      Object.values(forms).forEach(form => {
        form.classList.add('hidden');
      });
      forms[this.value].classList.remove('hidden');
    });
  });
}

// Função para atualizar forma de pagamento (CORRIGIDA)
function atualizarFormaPagamento() {
  const radioSelecionado = document.querySelector('input[name="pagamento"]:checked');
  if (!radioSelecionado) return;
  
  const valor = radioSelecionado.value;
  const formCredito = document.getElementById('formCredito');
  const formDebito = document.getElementById('formDebito');
  const formPix = document.getElementById('formPix');
  
  // Esconder todos os formulários
  formCredito.classList.add('hidden');
  formDebito.classList.add('hidden');
  formPix.classList.add('hidden');

  // Mostrar o formulário selecionado
  if (valor === 'credito') formCredito.classList.remove('hidden');
  if (valor === 'debito') formDebito.classList.remove('hidden');
  if (valor === 'pix') formPix.classList.remove('hidden');
}

// VALIDAÇÕES DE PAGAMENTO

// Configurar validações de pagamento
function configurarValidacoesPagamento() {
  // CPF no PIX
  const cpfInput = document.querySelector('#formPix input[placeholder="CPF"]');
  if (cpfInput) {
    cpfInput.addEventListener('input', formatarCPF);
    cpfInput.addEventListener('blur', validarCPF);
  }
  
  // Cartão de Crédito
  const numeroCartaoCredito = document.querySelector('#formCredito input[placeholder="Número do Cartão"]');
  if (numeroCartaoCredito) {
    numeroCartaoCredito.addEventListener('input', function(e) {
      formatarNumeroCartao(e, 'credito');
    });
    numeroCartaoCredito.addEventListener('blur', function(e) {
      validarCartao(e, 'credito');
    });
  }
  
  // Cartão de Débito
  const numeroCartaoDebito = document.querySelector('#formDebito input[placeholder="Número do Cartão"]');
  if (numeroCartaoDebito) {
    numeroCartaoDebito.addEventListener('input', function(e) {
      formatarNumeroCartao(e, 'debito');
    });
    numeroCartaoDebito.addEventListener('blur', function(e) {
      validarCartao(e, 'debito');
    });
  }
  
  // Validade dos cartões
  const validadeCredito = document.querySelector('#formCredito input[placeholder="Validade (MM/AA)"]');
  const validadeDebito = document.querySelector('#formDebito input[placeholder="Validade (MM/AA)"]');
  
  if (validadeCredito) {
    validadeCredito.addEventListener('input', formatarValidade);
    validadeCredito.addEventListener('blur', validarValidade);
  }
  
  if (validadeDebito) {
    validadeDebito.addEventListener('input', formatarValidade);
    validadeDebito.addEventListener('blur', validarValidade);
  }
  
  // CVV dos cartões
  const cvvCredito = document.querySelector('#formCredito input[placeholder="CVV"]');
  const cvvDebito = document.querySelector('#formDebito input[placeholder="CVV"]');
  
  if (cvvCredito) {
    cvvCredito.addEventListener('input', function(e) {
      formatarCVV(e, 3);
    });
  }
  
  if (cvvDebito) {
    cvvDebito.addEventListener('input', function(e) {
      formatarCVV(e, 3);
    });
  }
}

// Formatar CPF
function formatarCPF(e) {
  let value = e.target.value.replace(/\D/g, '');
  
  if (value.length > 11) {
    value = value.substring(0, 11);
  }
  
  if (value.length > 9) {
    value = value.replace(/^(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
  } else if (value.length > 6) {
    value = value.replace(/^(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
  } else if (value.length > 3) {
    value = value.replace(/^(\d{3})(\d{1,3})/, '$1.$2');
  }
  
  e.target.value = value;
  removerMensagemErro(e.target);
}

// Validar CPF
function validarCPF(e) {
  const cpf = e.target.value.replace(/\D/g, '');
  
  if (cpf.length === 0) return;
  
  if (cpf.length !== 11) {
    mostrarMensagemErro(e.target, 'CPF deve conter 11 dígitos');
    return;
  }
  
  if (/^(\d)\1{10}$/.test(cpf)) {
    mostrarMensagemErro(e.target, 'CPF inválido');
    return;
  }
  
  if (!validarAlgoritmoCPF(cpf)) {
    mostrarMensagemErro(e.target, 'CPF inválido');
    return;
  }
  
  mostrarMensagemSucesso(e.target, 'CPF válido');
}

// Validar algoritmo do CPF
function validarAlgoritmoCPF(cpf) {
  let soma = 0;
  let resto;
  
  for (let i = 1; i <= 9; i++) {
    soma += parseInt(cpf.substring(i - 1, i)) * (11 - i);
  }
  resto = (soma * 10) % 11;
  if (resto === 10 || resto === 11) resto = 0;
  if (resto !== parseInt(cpf.substring(9, 10))) return false;
  
  soma = 0;
  for (let i = 1; i <= 10; i++) {
    soma += parseInt(cpf.substring(i - 1, i)) * (12 - i);
  }
  resto = (soma * 10) % 11;
  if (resto === 10 || resto === 11) resto = 0;
  if (resto !== parseInt(cpf.substring(10, 11))) return false;
  
  return true;
}

// Formatar número do cartão
function formatarNumeroCartao(e, tipo) {
  let value = e.target.value.replace(/\D/g, '');
  
  const maxDigitos = tipo === 'credito' ? 16 : 19;
  if (value.length > maxDigitos) {
    value = value.substring(0, maxDigitos);
  }
  
  value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
  e.target.value = value;
  removerMensagemErro(e.target);
}

// Validar cartão
function validarCartao(e, tipo) {
  const numero = e.target.value.replace(/\D/g, '');
  
  if (numero.length === 0) return;
  
  if (tipo === 'credito') {
    if (numero.length !== 16) {
      mostrarMensagemErro(e.target, 'Cartão de crédito deve ter 16 dígitos');
      return;
    }
  } else if (tipo === 'debito') {
    if (numero.length < 13 || numero.length > 19) {
      mostrarMensagemErro(e.target, 'Cartão de débito deve ter entre 13 e 19 dígitos');
      return;
    }
  }
  
  mostrarMensagemSucesso(e.target, 'Número do cartão válido');
}

// Formatar validade
function formatarValidade(e) {
  let value = e.target.value.replace(/\D/g, '');
  
  if (value.length > 4) {
    value = value.substring(0, 4);
  }
  
  if (value.length > 2) {
    value = value.replace(/^(\d{2})(\d{1,2})/, '$1/$2');
  }
  
  e.target.value = value;
  removerMensagemErro(e.target);
}

// Validar validade
function validarValidade(e) {
  const validade = e.target.value;
  
  if (validade.length === 0) return;
  
  if (validade.length !== 5) {
    mostrarMensagemErro(e.target, 'Validade deve estar no formato MM/AA');
    return;
  }
  
  const [mes, ano] = validade.split('/');
  const mesNum = parseInt(mes);
  const anoNum = parseInt('20' + ano);
  
  if (mesNum < 1 || mesNum > 12) {
    mostrarMensagemErro(e.target, 'Mês inválido (01-12)');
    return;
  }
  
  const dataAtual = new Date();
  const anoAtual = dataAtual.getFullYear();
  const mesAtual = dataAtual.getMonth() + 1;
  
  if (anoNum < anoAtual || (anoNum === anoAtual && mesNum < mesAtual)) {
    mostrarMensagemErro(e.target, 'Cartão vencido');
    return;
  }
  
  mostrarMensagemSucesso(e.target, 'Validade válida');
}

// Formatar CVV
function formatarCVV(e, maxDigitos) {
  let value = e.target.value.replace(/\D/g, '');
  
  if (value.length > maxDigitos) {
    value = value.substring(0, maxDigitos);
  }
  
  e.target.value = value;
}

// Mostrar mensagem de erro
function mostrarMensagemErro(input, mensagem) {
  removerMensagemErro(input);
  
  const errorDiv = document.createElement('div');
  errorDiv.className = 'validation-error';
  errorDiv.textContent = mensagem;
  errorDiv.style.cssText = `
    color: #ff4444;
    font-size: 12px;
    margin-top: 5px;
    padding: 5px;
    background: rgba(255, 68, 68, 0.1);
    border-radius: 3px;
    border-left: 3px solid #ff4444;
  `;
  
  input.style.borderColor = '#ff4444';
  input.parentNode.insertBefore(errorDiv, input.nextSibling);
}

// Mostrar mensagem de sucesso
function mostrarMensagemSucesso(input, mensagem) {
  removerMensagemErro(input);
  
  const successDiv = document.createElement('div');
  successDiv.className = 'validation-success';
  successDiv.textContent = mensagem;
  successDiv.style.cssText = `
    color: #00ff00;
    font-size: 12px;
    margin-top: 5px;
    padding: 5px;
    background: rgba(0, 255, 0, 0.1);
    border-radius: 3px;
    border-left: 3px solid #00ff00;
  `;
  
  input.style.borderColor = '#00ff00';
  input.parentNode.insertBefore(successDiv, input.nextSibling);
  
  setTimeout(() => {
    if (successDiv.parentNode) {
      successDiv.parentNode.removeChild(successDiv);
      input.style.borderColor = '';
    }
  }, 3000);
}

// Remover mensagens de validação
function removerMensagemErro(input) {
  const existingError = input.parentNode.querySelector('.validation-error');
  const existingSuccess = input.parentNode.querySelector('.validation-success');
  
  if (existingError) {
    existingError.parentNode.removeChild(existingError);
  }
  
  if (existingSuccess) {
    existingSuccess.parentNode.removeChild(existingSuccess);
  }
  
  input.style.borderColor = '';
}

// Validar todos os campos antes de confirmar
function validarCamposPagamento() {
  const metodoPagamento = document.querySelector('input[name="pagamento"]:checked').value;
  let valido = true;
  
  if (metodoPagamento === 'pix') {
    const cpfInput = document.querySelector('#formPix input[placeholder="CPF"]');
    const cpf = cpfInput.value.replace(/\D/g, '');
    
    if (cpf.length !== 11 || !validarAlgoritmoCPF(cpf)) {
      mostrarMensagemErro(cpfInput, 'CPF inválido ou incompleto');
      valido = false;
    }
  } else if (metodoPagamento === 'credito') {
    const numeroInput = document.querySelector('#formCredito input[placeholder="Número do Cartão"]');
    const validadeInput = document.querySelector('#formCredito input[placeholder="Validade (MM/AA)"]');
    const cvvInput = document.querySelector('#formCredito input[placeholder="CVV"]');
    
    const numero = numeroInput.value.replace(/\D/g, '');
    if (numero.length !== 16) {
      mostrarMensagemErro(numeroInput, 'Cartão de crédito deve ter 16 dígitos');
      valido = false;
    }
    
    if (validadeInput.value.length !== 5) {
      mostrarMensagemErro(validadeInput, 'Validade obrigatória (MM/AA)');
      valido = false;
    }
    
    if (cvvInput.value.length !== 3) {
      mostrarMensagemErro(cvvInput, 'CVV deve ter 3 dígitos');
      valido = false;
    }
  } else if (metodoPagamento === 'debito') {
    const numeroInput = document.querySelector('#formDebito input[placeholder="Número do Cartão"]');
    const validadeInput = document.querySelector('#formDebito input[placeholder="Validade (MM/AA)"]');
    const cvvInput = document.querySelector('#formDebito input[placeholder="CVV"]');
    
    const numero = numeroInput.value.replace(/\D/g, '');
    if (numero.length < 13 || numero.length > 19) {
      mostrarMensagemErro(numeroInput, 'Cartão de débito deve ter entre 13 e 19 dígitos');
      valido = false;
    }
    
    if (validadeInput.value.length !== 5) {
      mostrarMensagemErro(validadeInput, 'Validade obrigatória (MM/AA)');
      valido = false;
    }
    
    if (cvvInput.value.length !== 3) {
      mostrarMensagemErro(cvvInput, 'CVV deve ter 3 dígitos');
      valido = false;
    }
  }
  
  return valido;
}

// FUNÇÕES DO CEP

// Buscar CEP
async function buscarCEP() {
  const cepInput = document.getElementById('cep');
  const btnBuscar = document.getElementById('btnBuscarCep');
  const loading = document.getElementById('loadingCep');
  const erro = document.getElementById('erroCep');
  const enderecoConfirmado = document.getElementById('enderecoConfirmado');
  
  let cep = cepInput.value.replace(/\D/g, '');
  
  if (cep.length !== 8) {
    mostrarErro('CEP deve conter 8 dígitos');
    return;
  }
  
  loading.style.display = 'block';
  erro.style.display = 'none';
  enderecoConfirmado.style.display = 'none';
  btnBuscar.disabled = true;
  btnBuscar.textContent = 'BUSCANDO...';
  
  try {
    const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
    const data = await response.json();
    
    if (data.erro) {
      throw new Error('CEP não encontrado');
    }
    
    preencherEndereco(data);
    mostrarEnderecoConfirmado(data);
    
    enderecoConfirmadoViaCep = true;
    freteCalculado = 15.00;
    document.getElementById('freteFinal').textContent = `₪ ${freteCalculado.toFixed(2)}`;
    atualizarTotais();
    
  } catch (error) {
    console.error('Erro ao buscar CEP:', error);
    mostrarErro('Erro ao consultar CEP. Verifique sua conexão e tente novamente.');
    
    enderecoConfirmadoViaCep = false;
    freteCalculado = 0;
    document.getElementById('freteFinal').textContent = 'A calcular';
    atualizarTotais();
  } finally {
    loading.style.display = 'none';
    btnBuscar.disabled = false;
    btnBuscar.textContent = 'BUSCAR';
  }
}

function preencherEndereco(dados) {
  document.getElementById('rua').value = dados.logradouro || '';
  document.getElementById('bairro').value = dados.bairro || '';
  document.getElementById('cidade').value = dados.localidade || '';
  document.getElementById('estado').value = dados.uf || '';
  
  document.getElementById('numero').focus();
}

function mostrarEnderecoConfirmado(dados) {
  const enderecoCompleto = `${dados.logradouro}, ${dados.bairro}, ${dados.localidade} - ${dados.uf}`;
  document.getElementById('enderecoCompleto').textContent = enderecoCompleto;
  document.getElementById('enderecoConfirmado').style.display = 'block';
}

function mostrarErro(mensagem) {
  const erro = document.getElementById('erroCep');
  erro.querySelector('p').textContent = `⚠️ ${mensagem}`;
  erro.style.display = 'block';
  
  setTimeout(() => {
    erro.style.display = 'none';
  }, 5000);
}

// Formatação do CEP
document.getElementById('cep').addEventListener('input', function(e) {
  let value = e.target.value.replace(/\D/g, '');
  if (value.length > 5) {
    value = value.replace(/^(\d{5})(\d)/, '$1-$2');
  }
  e.target.value = value;
  
  if (this.value.length < 8) {
    document.getElementById('rua').value = '';
    document.getElementById('bairro').value = '';
    document.getElementById('cidade').value = '';
    document.getElementById('estado').value = '';
    document.getElementById('enderecoConfirmado').style.display = 'none';
    document.getElementById('erroCep').style.display = 'none';
    
    enderecoConfirmadoViaCep = false;
    freteCalculado = 0;
    document.getElementById('freteFinal').textContent = 'A calcular';
    atualizarTotais();
  }
});

document.getElementById('cep').addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    buscarCEP();
  }
});

// Confirmar missão
// compra.php - Modificar apenas a função confirmarMissao()
function confirmarMissao() {
  if (totalCompra === 0) {
    alert("Não há itens no carrinho para finalizar a compra!");
    return;
  }
  
  const cep = document.getElementById('cep').value;
  const numero = document.getElementById('numero').value;
  
  if (!cep || !numero) {
    alert("Por favor, preencha o endereço de entrega!");
    return;
  }
  
  if (!validarCamposPagamento()) {
    alert("Por favor, corrija os erros nos dados de pagamento!");
    return;
  }
  
  // Obter método de pagamento selecionado
  const metodoPagamento = document.querySelector('input[name="pagamento"]:checked').value;
  
  // Preparar dados do pedido
  const dadosPedido = {
    metodoPagamento: metodoPagamento,
    endereco: {
      cep: cep,
      rua: document.getElementById('rua').value,
      numero: numero,
      complemento: document.getElementById('complemento').value,
      bairro: document.getElementById('bairro').value,
      cidade: document.getElementById('cidade').value,
      estado: document.getElementById('estado').value
    },
    total: totalCompra + freteCalculado
  };
  
  // Desabilitar botão para evitar duplo clique
  const btnConfirmar = event.target;
  btnConfirmar.disabled = true;
  btnConfirmar.textContent = 'PROCESSANDO...';
  
  // Enviar pedido para o servidor
  fetch('process_pedido.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(dadosPedido)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert(`O Império agradece sua lealdade! Seu pedido #${data.idPedido} no valor de ₪ ${data.total.toFixed(2)} foi processado com sucesso!`);
      // Redirecionar para o catálogo
      window.location.href = 'catalogo.php';
    } else {
      alert('Erro ao processar pedido: ' + data.message);
      // Reabilitar botão em caso de erro
      btnConfirmar.disabled = false;
      btnConfirmar.textContent = 'CONFIRMAR MISSÃO';
    }
  })
  .catch(error => {
    console.error('Erro:', error);
    alert('Erro de conexão. Tente novamente.');
    // Reabilitar botão em caso de erro
    btnConfirmar.disabled = false;
    btnConfirmar.textContent = 'CONFIRMAR MISSÃO';
  });
}
</script>
</body>
</html>