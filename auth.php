<?php
session_start();

require_once 'security.php';

class Auth {
    private $conn;
    private $security;
    
    public function __construct($db) {
        $this->conn = $db;
        $this->security = new Security($db);
    }
    
    public function login($email, $senha) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        if ($this->security->verificarBloqueio($email)) {
            $this->security->registrarTentativaLogin($email, false, $ip, $userAgent);
            return ['success' => false, 'message' => 'Conta temporariamente bloqueada devido a muitas tentativas de login'];
        }
        
        $query = "SELECT id, nome, email, senha, salt, tipo, email_verificado FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$row['email_verificado']) {
                return ['success' => false, 'message' => 'Email não verificado. Verifique sua caixa de entrada'];
            }
            
            if ($this->security->verificarSenha($senha, $row['senha'], $row['salt'])) {
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_nome'] = $row['nome'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_tipo'] = $row['tipo'];
                $_SESSION['login_time'] = time();
                
                $this->security->registrarTentativaLogin($email, true, $ip, $userAgent);
                return ['success' => true, 'message' => 'Login realizado com sucesso'];
            }
        }
        
        $this->security->registrarTentativaLogin($email, false, $ip, $userAgent);
        return ['success' => false, 'message' => 'Email ou senha incorretos'];
    }
    
    public function register($nome, $email, $senha, $telefone = '', $endereco = '') {
        $email = $this->security->sanitizarInput($email);
        $nome = $this->security->sanitizarInput($nome);
        
        if (!$this->security->validarEmail($email)) {
            return ['success' => false, 'message' => 'Email inválido'];
        }
        
        $errosSenha = $this->security->validarForcaSenha($senha);
        if (!empty($errosSenha)) {
            return ['success' => false, 'message' => implode(', ', $errosSenha)];
        }
        
        // Verificar se email já existe
        $query = "SELECT id FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email já cadastrado'];
        }
        
        $salt = $this->security->gerarSalt();
        $senha_hash = $this->security->criptografarSenha($senha, $salt);
        $token_verificacao = bin2hex(random_bytes(32));
        
        // Inserir novo usuário
        $query = "INSERT INTO usuarios (nome, email, senha, salt, telefone, endereco, token_verificacao) 
                  VALUES (:nome, :email, :senha, :salt, :telefone, :endereco, :token_verificacao)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha_hash);
        $stmt->bindParam(':salt', $salt);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':token_verificacao', $token_verificacao);
        
        if ($stmt->execute()) {
            // TODO: Enviar email de verificação
            return ['success' => true, 'message' => 'Cadastro realizado! Verifique seu email para ativar a conta'];
        }
        
        return ['success' => false, 'message' => 'Erro ao cadastrar usuário'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['user_tipo']) && $_SESSION['user_tipo'] === 'admin';
    }
    
    public function logout() {
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
}
?>
