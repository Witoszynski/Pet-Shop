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
        $error = 'Token de segurança inválido. Tente novamente.';
    } else {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        
        $resultado = $auth->login($email, $senha);
        
        if ($resultado['success']) {
            header('Location: index.php');
            exit();
        } else {
            $error = $resultado['message'];
        }
    }
}

$page_title = 'Login - PetCare';
include 'includes/header.php';
?>

<main class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-white text-2xl">🐾</span>
            </div>
            <h2 class="font-heading font-bold text-3xl text-gray-900">Entrar na sua conta</h2>
            <p class="mt-2 text-gray-600">Acesse sua conta para agendar serviços</p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST">
            <!-- Token CSRF para segurança -->
            <input type="hidden" name="csrf_token" value="<?php echo $auth->security->gerarTokenCSRF(); ?>">
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary"
                           placeholder="seu@email.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div>
                    <label for="senha" class="block text-sm font-medium text-gray-700">Senha</label>
                    <input id="senha" name="senha" type="password" required 
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary"
                           placeholder="Sua senha"
                           minlength="8">
                </div>
            </div>
            
            <!-- Adicionando opção "Lembrar-me" e "Esqueci a senha" -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="lembrar" name="lembrar" type="checkbox" 
                           class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                    <label for="lembrar" class="ml-2 block text-sm text-gray-900">
                        Lembrar-me
                    </label>
                </div>
                
                <div class="text-sm">
                    <a href="esqueci-senha.php" class="text-primary hover:underline">
                        Esqueci minha senha
                    </a>
                </div>
            </div>
            
            <div>
                <button type="submit" 
                        class="w-full bg-primary text-white py-2 px-4 rounded-md hover:opacity-90 transition-opacity font-semibold">
                    Entrar
                </button>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Não tem uma conta? 
                    <a href="registro.php" class="text-primary hover:underline font-medium">Cadastre-se aqui</a>
                </p>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
