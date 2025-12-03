<?php
session_start();
require_once 'config/database.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

// Conectar ao banco usando a classe Database
$database = new Database();
$pdo = $database->getConnection();

if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Erro de conexão']);
    exit;
}

$idUsuario = $_SESSION['user_id'];

try {
    // Buscar itens do carrinho com informações do produto
    $stmt = $pdo->prepare("
        SELECT c.idProduto, c.quantidadeProduto, p.nome, p.preco, p.imagem 
        FROM carrinho c 
        JOIN produtos p ON c.idProduto = p.id 
        WHERE c.idUsuario = ?
    ");
    $stmt->execute([$idUsuario]);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'itens' => $itens]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar carrinho: ' . $e->getMessage()]);
}
?>