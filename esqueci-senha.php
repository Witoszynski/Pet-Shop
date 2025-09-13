<?php
if (file_exists('.env.php')) {
    require_once '.env.php';
}

require_once 'config/database.php';
require_once 'includes/auth.php';

$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

$error = '';
$success = '';

if ($_POST) {
    if (!isset($_POST['csrf_token']) || !$auth->security->verificarTokenCSRF($_POST['csrf_token'])) {
        $error = 'Token de segurança inválido.';
    } else {
        $email = $auth->security->sanitizarInput($_POST['email'] ?? '');
        
        if ($auth->security->validarEmail($email)) {
            // Gerar token de reset
            $token = bin2hex(random_bytes(32));
            $expira = date('Y-m-d H:i:s', time() + 3600); // 1 hora
            
            $query = "UPDATE usuarios SET token_reset = :token, token_reset_expira = :expira WHERE email = :email";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expira', $expira);
            $stmt->bindParam(':email', $email);
            
            if ($stmt->execute() && $stmt->rowCount() > 0) {
                // TODO: Enviar email com link de reset
                $success = 'Se o email existir em nossa base, você receberá instruções para redefinir sua senha.';
            } else {
                $success = 'Se o email existir em nossa base, você receberá instruções para redefinir sua senha.';
            }
        } else {
            $error = 'Email inválido.';
        }
    }
}

$page_title = 'Recuperar Senha - PetCare';
include 'includes/header.php';
?>

<main class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-white text-2xl">🔑</span>
            </div>
            <h2 class="font-heading font-bold text-3xl text-gray-900">Recuperar Senha</h2>
            <p class="mt-2 text-gray-600">Digite seu email para receber instruções</p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $auth->security->gerarTokenCSRF(); ?>">
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary"
                       placeholder="seu@email.com">
            </div>
            
            <div>
                <button type="submit" 
                        class="w-full bg-primary text-white py-2 px-4 rounded-md hover:opacity-90 transition-opacity font-semibold">
                    Enviar Instruções
                </button>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Lembrou da senha? 
                    <a href="login.php" class="text-primary hover:underline font-medium">Fazer login</a>
                </p>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
