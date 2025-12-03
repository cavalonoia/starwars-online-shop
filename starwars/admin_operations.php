<?php
// Evitar qualquer saída antes do JSON
ob_start();

require_once 'config/database.php';

// Limpar qualquer saída anterior e definir header
ob_clean();
header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

$action = $_POST['action'] ?? '';
$type = $_POST['type'] ?? '';

// Roteamento baseado no tipo (usuario ou produto)
if ($type === 'usuario') {
    switch($action) {
        case 'add':
            addUsuario($db);
            break;
        case 'get':
            getUsuario($db);
            break;
        case 'update':
            updateUsuario($db);
            break;
        case 'delete':
            deleteUsuario($db);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida para usuário']);
    }
} elseif ($type === 'produto') {
    switch($action) {
        case 'add':
            addProduto($db);
            break;
        case 'get':
            getProduto($db);
            break;
        case 'update':
            updateProduto($db);
            break;
        case 'delete':
            deleteProduto($db);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida para produto']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Tipo de operação não especificado']);
}

// ==== FUNÇÕES DE USUÁRIO ====

function addUsuario($db) {
    try {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $is_admin = $_POST['is_admin'] ?? 0;
        
        // Validações básicas
        if (empty($nome) || empty($email) || empty($senha)) {
            echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
            return;
        }
        
        // Verifica se email já existe
        $checkQuery = "SELECT id FROM usuarios WHERE email = :email";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Email já cadastrado no sistema']);
            return;
        }
        
        // Hash da senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        
        // Insere usuário
        $query = "INSERT INTO usuarios (nome, email, senha, is_admin) VALUES (:nome, :email, :senha, :is_admin)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senhaHash);
        $stmt->bindParam(':is_admin', $is_admin);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Recruta cadastrado com sucesso!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar recruta']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function getUsuario($db) {
    try {
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID do usuário é obrigatório']);
            return;
        }
        
        $query = "SELECT id, nome, email, is_admin FROM usuarios WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $usuario]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Usuário não encontrado']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function updateUsuario($db) {
    try {
        $id = $_POST['id'] ?? '';
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $is_admin = $_POST['is_admin'] ?? 0;
        
        if (empty($id) || empty($nome) || empty($email)) {
            echo json_encode(['success' => false, 'message' => 'ID, nome e email são obrigatórios']);
            return;
        }
        
        // Verifica se email já existe para outro usuário
        $checkQuery = "SELECT id FROM usuarios WHERE email = :email AND id != :id";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->bindParam(':id', $id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Email já está sendo usado por outro usuário']);
            return;
        }
        
        // Monta query baseado se senha foi fornecida
        if (!empty($senha)) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $query = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, is_admin = :is_admin WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':senha', $senhaHash);
        } else {
            $query = "UPDATE usuarios SET nome = :nome, email = :email, is_admin = :is_admin WHERE id = :id";
            $stmt = $db->prepare($query);
        }
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':is_admin', $is_admin);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Recruta atualizado com sucesso!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar recruta']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function deleteUsuario($db) {
    try {
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID do usuário é obrigatório']);
            return;
        }
        
        $query = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Recruta removido com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Usuário não encontrado']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao remover recruta']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

// ==== FUNÇÕES DE PRODUTO ====

function addProduto($db) {
    try {
        $nome = $_POST['nome'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $preco = $_POST['preco'] ?? '';
        $imagem = $_POST['imagem'] ?? '';
        
        // Validações básicas
        if (empty($nome) || empty($descricao) || empty($preco) || empty($imagem)) {
            echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
            return;
        }
        
        // Validação do preço
        if (!is_numeric($preco) || $preco <= 0) {
            echo json_encode(['success' => false, 'message' => 'Preço deve ser um valor numérico positivo']);
            return;
        }
        
        // Insere produto
        $query = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (:nome, :descricao, :preco, :imagem)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':preco', $preco);
        $stmt->bindParam(':imagem', $imagem);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Armamento imperial cadastrado com sucesso!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar produto']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function getProduto($db) {
    try {
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID do produto é obrigatório']);
            return;
        }
        
        $query = "SELECT id, nome, descricao, preco, imagem FROM produtos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $produto]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function updateProduto($db) {
    try {
        $id = $_POST['id'] ?? '';
        $nome = $_POST['nome'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $preco = $_POST['preco'] ?? '';
        $imagem = $_POST['imagem'] ?? '';
        
        if (empty($id) || empty($nome) || empty($descricao) || empty($preco) || empty($imagem)) {
            echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
            return;
        }
        
        // Validação do preço
        if (!is_numeric($preco) || $preco <= 0) {
            echo json_encode(['success' => false, 'message' => 'Preço deve ser um valor numérico positivo']);
            return;
        }
        
        $query = "UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco, imagem = :imagem WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':preco', $preco);
        $stmt->bindParam(':imagem', $imagem);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Armamento imperial atualizado com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Nenhuma alteração foi feita ou produto não encontrado']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar produto']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

function deleteProduto($db) {
    try {
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID do produto é obrigatório']);
            return;
        }
        
        $query = "DELETE FROM produtos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Armamento imperial removido com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao remover produto']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

// Finalizar o buffer de saída
ob_end_flush();
?>