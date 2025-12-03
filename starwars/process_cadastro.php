<?php
// process_cadastro.php
session_start();
require_once 'config/database.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    
    // Array para armazenar erros
    $errors = array();
    
    // Validações básicas
    if (empty($nome)) {
        $errors[] = "Nome é obrigatório!";
    } elseif (strlen($nome) < 2) {
        $errors[] = "Nome deve ter pelo menos 2 caracteres!";
    }
    
    if (empty($email)) {
        $errors[] = "Email é obrigatório!";
    }
    
    if (empty($senha)) {
        $errors[] = "Senha é obrigatória!";
    } elseif (strlen($senha) < 4) {
        $errors[] = "Senha deve ter pelo menos  caracteres!";
    }
    
    // Verificar se email já existe
    if (empty($errors)) {
        try {
            $query = "SELECT id FROM usuarios WHERE email = :email";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":email", $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = "Este email já está cadastrado!";
            }
        } catch (PDOException $e) {
            $errors[] = "Erro ao verificar email!";
            error_log("Erro ao verificar email: " . $e->getMessage());
        }
    }
    
    // Se não há erros, cadastrar usuário
    if (empty($errors)) {
        try {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            
            // Inserir usuário com is_admin = 0 por padrão
            $query = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":nome", $nome);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":senha", $senha_hash);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Cadastro realizado com sucesso! Faça login para continuar.";
                header("Location: login.php");
                exit();
            } else {
                $errors[] = "Erro ao cadastrar usuário!";
            }
            
        } catch (PDOException $e) {
            $errors[] = "Erro no sistema. Tente novamente.";
            error_log("Erro ao cadastrar usuário: " . $e->getMessage());
        }
    }
    
    // Se há erros, armazenar na sessão e redirecionar
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = array(
            'nome' => $nome,
            'email' => $email
        ); // Não armazenar senhas
        header("Location: cadastro.php");
        exit();
    }
}
?>