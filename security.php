<?php
class Security {
    private $conn;
    private $max_tentativas = 5;
    private $tempo_bloqueio = 900; // 15 minutos
    
    public function __construct($db) {
        $this->conn = $db;
        $this->configurarSessao();
    }
    
    private function configurarSessao() {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Regenerar ID da sessão periodicamente
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    
    public function gerarSalt($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    public function criptografarSenha($senha, $salt) {
        $options = [
            'memory_cost' => 65536, // 64 MB
            'time_cost' => 4,       // 4 iterações
            'threads' => 3,         // 3 threads
        ];
        
        return password_hash($senha . $salt, PASSWORD_ARGON2ID, $options);
    }
    
    public function verificarSenha($senha, $hash, $salt) {
        return password_verify($senha . $salt, $hash);
    }
    
    public function validarForcaSenha($senha) {
        $erros = [];
        
        if (strlen($senha) < 8) {
            $erros[] = "Senha deve ter pelo menos 8 caracteres";
        }
        
        if (!preg_match('/[A-Z]/', $senha)) {
            $erros[] = "Senha deve conter pelo menos uma letra maiúscula";
        }
        
        if (!preg_match('/[a-z]/', $senha)) {
            $erros[] = "Senha deve conter pelo menos uma letra minúscula";
        }
        
        if (!preg_match('/[0-9]/', $senha)) {
            $erros[] = "Senha deve conter pelo menos um número";
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $senha)) {
            $erros[] = "Senha deve conter pelo menos um caractere especial";
        }
        
        return $erros;
    }
    
    public function verificarBloqueio($email) {
        $query = "SELECT tentativas_login, bloqueado_ate FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['bloqueado_ate'] && strtotime($row['bloqueado_ate']) > time()) {
                return true; // Ainda bloqueado
            }
        }
        
        return false;
    }
    
    public function registrarTentativaLogin($email, $sucesso, $ip, $userAgent) {
        $query = "INSERT INTO logs_seguranca (usuario_id, ip_address, user_agent, acao, sucesso) 
                  VALUES ((SELECT id FROM usuarios WHERE email = :email), :ip, :user_agent, 'login', :sucesso)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':user_agent', $userAgent);
        $stmt->bindParam(':sucesso', $sucesso, PDO::PARAM_BOOL);
        $stmt->execute();
        
        if (!$sucesso) {
            $this->incrementarTentativas($email);
        } else {
            $this->resetarTentativas($email);
        }
    }
    
    private function incrementarTentativas($email) {
        $query = "UPDATE usuarios SET tentativas_login = tentativas_login + 1 WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        // Verificar se deve bloquear
        $query = "SELECT tentativas_login FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['tentativas_login'] >= $this->max_tentativas) {
                $bloqueio_ate = date('Y-m-d H:i:s', time() + $this->tempo_bloqueio);
                $query = "UPDATE usuarios SET bloqueado_ate = :bloqueio_ate WHERE email = :email";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':bloqueio_ate', $bloqueio_ate);
                $stmt->bindParam(':email', $email);
                $stmt->execute();
            }
        }
    }
    
    private function resetarTentativas($email) {
        $query = "UPDATE usuarios SET tentativas_login = 0, bloqueado_ate = NULL, ultimo_login = NOW() WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    }
    
    public function gerarTokenCSRF() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public function verificarTokenCSRF($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    public function sanitizarInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
?>
