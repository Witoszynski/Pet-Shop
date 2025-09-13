<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

$error = '';
$success = '';

if ($_POST) {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    
    if ($senha !== $confirmar_senha) {
        $error = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $error = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($auth->register($nome, $email, $senha, $telefone, $endereco)) {
        $success = 'Conta criada com sucesso! Você pode fazer login agora.';
    } else {
        $error = 'Este email já está cadastrado.';
    }
}

$page_title = 'Cadastro - PetCare';
include 'includes/header.php';
?>

<main class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-white text-2xl">🐾</span>
            </div>
            <h2 class="font-heading font-bold text-3xl text-gray-900">Criar conta</h2>
            <p class="mt-2 text-gray-600">Cadastre-se para agendar serviços</p>
        </div>
        
        <form method="POST" class="space-y-4">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                <input id="nome" name="nome" type="text" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                <input id="telefone" name="telefone" type="tel" 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label for="endereco" class="block text-sm font-medium text-gray-700">Endereço</label>
                <textarea id="endereco" name="endereco" rows="2"
                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary"></textarea>
            </div>
            
            <div>
                <label for="senha" class="block text-sm font-medium text-gray-700">Senha</label>
                <input id="senha" name="senha" type="password" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
            </div>
            
            <div>
                <label for="confirmar_senha" class="block text-sm font-medium text-gray-700">Confirmar Senha</label>
                <input id="confirmar_senha" name="confirmar_senha" type="password" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
            </div>
            
            <button type="submit" 
                    class="w-full bg-primary text-white py-2 px-4 rounded-md hover:opacity-90 transition-opacity font-semibold">
                Criar Conta
            </button>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Já tem uma conta? 
                    <a href="login.php" class="text-primary hover:underline font-medium">Faça login</a>
                </p>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
