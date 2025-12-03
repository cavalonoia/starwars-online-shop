<?php
session_start();
require_once 'config/database.php';

// Habilitar exibição de erros para debug (remover em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Método inválido']);
        exit;
    }

    if (!isset($_POST['idProduto'])) {
        echo json_encode(['success' => false, 'message' => 'ID do produto não informado']);
        exit;
    }

    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Erro de conexão com o banco']);
        exit;
    }

    $idUsuario = $_SESSION['user_id'];
    $idProduto = (int)$_POST['idProduto'];
    $quantidade = isset($_POST['quantidade']) ? (int)$_POST['quantidade'] : 1;

    if ($quantidade <= 0) {
        echo json_encode(['success' => false, 'message' => 'Quantidade inválida']);
        exit;
    }

    // Verificar se o produto existe e está disponível
    $stmt = $pdo->prepare("SELECT id, nome FROM produtos WHERE id = ?");
    $stmt->execute([$idProduto]);
    $produto = $stmt->fetch();
    
    if (!$produto) {
        echo json_encode(['success' => false, 'message' => 'Produto não encontrado ou não disponível']);
        exit;
    }

    // Verificar se o produto já existe no carrinho
    $stmt = $pdo->prepare("SELECT quantidadeProduto FROM carrinho WHERE idUsuario = ? AND idProduto = ?");
    $stmt->execute([$idUsuario, $idProduto]);
    $itemExistente = $stmt->fetch();

    if ($itemExistente) {
        // Se já existe, atualizar a quantidade
        $novaQuantidade = $itemExistente['quantidadeProduto'] + $quantidade;
        $stmt = $pdo->prepare("UPDATE carrinho SET quantidadeProduto = ? WHERE idUsuario = ? AND idProduto = ?");
        $stmt->execute([$novaQuantidade, $idUsuario, $idProduto]);
        $mensagem = 'Quantidade atualizada no carrinho';
    } else {
        // Se não existe, inserir novo item
        $stmt = $pdo->prepare("INSERT INTO carrinho (idUsuario, idProduto, quantidadeProduto) VALUES (?, ?, ?)");
        $stmt->execute([$idUsuario, $idProduto, $quantidade]);
        $mensagem = 'Item adicionado ao carrinho';
    }

    echo json_encode(['success' => true, 'message' => $mensagem]);
    
} catch (PDOException $e) {
    error_log("Erro PDO ao adicionar item ao carrinho: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro de banco de dados: ' . $e->getMessage()]);
} catch (Exception $e) {
    error_log("Erro geral ao adicionar item ao carrinho: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro interno do servidor: ' . $e->getMessage()]);
}
?>