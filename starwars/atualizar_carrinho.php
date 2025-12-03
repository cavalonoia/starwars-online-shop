// atualizar_carrinho.php
<?php
session_start();
require_once 'config/database.php';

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
$acao = $_POST['acao'];
$idProduto = (int)$_POST['idProduto'];

try {
    if ($acao === 'remover') {
        // Remover item do carrinho
        $stmt = $pdo->prepare("DELETE FROM carrinho WHERE idUsuario = ? AND idProduto = ?");
        $stmt->execute([$idUsuario, $idProduto]);
        echo json_encode(['success' => true, 'message' => 'Item removido']);
    } elseif ($acao === 'atualizar') {
        $quantidade = (int)$_POST['quantidade'];
        if ($quantidade <= 0) {
            // Se quantidade for 0 ou menor, remover item
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE idUsuario = ? AND idProduto = ?");
            $stmt->execute([$idUsuario, $idProduto]);
        } else {
            // Atualizar quantidade
            $stmt = $pdo->prepare("UPDATE carrinho SET quantidadeProduto = ? WHERE idUsuario = ? AND idProduto = ?");
            $stmt->execute([$quantidade, $idUsuario, $idProduto]);
        }
        echo json_encode(['success' => true, 'message' => 'Carrinho atualizado']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar carrinho: ' . $e->getMessage()]);
}
?>