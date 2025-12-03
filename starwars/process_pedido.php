<?php
// processar_pedido.php
session_start();
require_once 'config/database.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado']);
    exit;
}

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Receber dados JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Iniciar transação
    $conn->beginTransaction();
    
    // Validar dados obrigatórios
    if (empty($input['metodoPagamento']) || empty($input['endereco'])) {
        throw new Exception('Dados obrigatórios não fornecidos');
    }
    
    // Mapear método de pagamento
    $metodosValidos = ['credito' => 'Credito', 'debito' => 'Debito', 'pix' => 'Pix'];
    $metodoPagamento = $metodosValidos[$input['metodoPagamento']] ?? null;
    
    if (!$metodoPagamento) {
        throw new Exception('Método de pagamento inválido');
    }
    
    // Buscar itens do carrinho do usuário
    $queryCarrinho = "SELECT c.idProduto, c.quantidadeProduto, p.preco 
                      FROM carrinho c 
                      INNER JOIN produtos p ON c.idProduto = p.id 
                      WHERE c.idUsuario = :idUsuario";
    
    $stmtCarrinho = $conn->prepare($queryCarrinho);
    $stmtCarrinho->bindParam(':idUsuario', $_SESSION['user_id']);
    $stmtCarrinho->execute();
    
    $itensCarrinho = $stmtCarrinho->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($itensCarrinho)) {
        throw new Exception('Carrinho vazio');
    }
    
    // Inserir pedido na tabela pedidos
    $queryPedido = "INSERT INTO pedidos (idUsuario, MetodoPagamento, status) 
                    VALUES (:idUsuario, :metodoPagamento, 'Em Andamento')";
    
    $stmtPedido = $conn->prepare($queryPedido);
    $stmtPedido->bindParam(':idUsuario', $_SESSION['user_id']);
    $stmtPedido->bindParam(':metodoPagamento', $metodoPagamento);
    $stmtPedido->execute();
    
    // Obter o ID do pedido recém-criado
    $idPedido = $conn->lastInsertId();
    
    // Inserir itens do pedido na tabela produtos_pedido
    $queryProdutosPedido = "INSERT INTO produtos_pedido (idPedido, idProduto, quantidadeProduto) 
                            VALUES (:idPedido, :idProduto, :quantidadeProduto)";
    
    $stmtProdutosPedido = $conn->prepare($queryProdutosPedido);
    
    $totalPedido = 0;
    
    foreach ($itensCarrinho as $item) {
        $stmtProdutosPedido->bindParam(':idPedido', $idPedido);
        $stmtProdutosPedido->bindParam(':idProduto', $item['idProduto']);
        $stmtProdutosPedido->bindParam(':quantidadeProduto', $item['quantidadeProduto']);
        $stmtProdutosPedido->execute();
        
        $totalPedido += $item['preco'] * $item['quantidadeProduto'];
    }
    
    // Limpar carrinho do usuário
    $queryLimparCarrinho = "DELETE FROM carrinho WHERE idUsuario = :idUsuario";
    $stmtLimparCarrinho = $conn->prepare($queryLimparCarrinho);
    $stmtLimparCarrinho->bindParam(':idUsuario', $_SESSION['user_id']);
    $stmtLimparCarrinho->execute();
    
    // Confirmar transação
    $conn->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Pedido realizado com sucesso!',
        'idPedido' => $idPedido,
        'total' => $totalPedido
    ]);
    
} catch (Exception $e) {
    // Reverter transação em caso de erro
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    
    echo json_encode([
        'success' => false, 
        'message' => 'Erro ao processar pedido: ' . $e->getMessage()
    ]);
}
?>