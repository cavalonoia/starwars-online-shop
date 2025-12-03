<?php
session_start();
require_once 'config/database.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    // Validação básica
    if (empty($email) || empty($senha)) {
        $_SESSION['error'] = "Email e senha são obrigatórios!";
        header("Location: login.php");
        exit();
    }
    
    try {
        // Query para buscar usuário
        $query = "SELECT id, nome, email, senha, is_admin FROM usuarios WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar senha (assumindo que está hasheada)
            if (password_verify($senha, $user['senha'])) {
                // Verificar se é admin quando necessário
                if ($is_admin && $user['is_admin'] != 1) {
                    $_SESSION['error'] = "Acesso negado! Privilégios insuficientes.";
                    header("Location: login.php");
                    exit();
                }
                
                // Login bem-sucedido
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['logged_in'] = true;
                
                // Redirecionar baseado no tipo de usuário
                if ($user['is_admin'] == 1) {
                    header("Location: admin.php");
                } else {
                    header("Location: catalogo.php");
                }
                exit();
                
            } else {
                $_SESSION['error'] = "Credenciais inválidas!";
            }
        } else {
            $_SESSION['error'] = "Usuário não encontrado!";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro no sistema. Tente novamente.";
        error_log("Erro de login: " . $e->getMessage());
    }
    
    header("Location: login.php");
    exit();
}
?>