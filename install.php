<?php
if (file_exists('.env.php')) {
    require_once '.env.php';
}

require_once 'config/database.php';

$database = new Database();
$status = [];

// Verificar conexão com banco
try {
    $db = $database->getConnection();
    $status['database'] = ['status' => 'success', 'message' => 'Conexão com banco estabelecida'];
} catch (Exception $e) {
    $status['database'] = ['status' => 'error', 'message' => 'Erro na conexão: ' . $e->getMessage()];
}

// Verificar se tabelas existem
if (isset($db)) {
    $tabelas = ['usuarios', 'servicos', 'agendamentos', 'logs_seguranca', 'sessoes_ativas'];
    foreach ($tabelas as $tabela) {
        try {
            $stmt = $db->query("SELECT 1 FROM $tabela LIMIT 1");
            $status["tabela_$tabela"] = ['status' => 'success', 'message' => "Tabela $tabela existe"];
        } catch (Exception $e) {
            $status["tabela_$tabela"] = ['status' => 'error', 'message' => "Tabela $tabela não encontrada"];
        }
    }
}

// Verificar extensões PHP
$extensoes = ['pdo', 'pdo_mysql', 'openssl', 'mbstring'];
foreach ($extensoes as $ext) {
    if (extension_loaded($ext)) {
        $status["ext_$ext"] = ['status' => 'success', 'message' => "Extensão $ext carregada"];
    } else {
        $status["ext_$ext"] = ['status' => 'error', 'message' => "Extensão $ext não encontrada"];
    }
}

// Verificar permissões de diretório
$diretorios = ['uploads', 'logs'];
foreach ($diretorios as $dir) {
    if (is_writable($dir)) {
        $status["dir_$dir"] = ['status' => 'success', 'message' => "Diretório $dir com permissão de escrita"];
    } else {
        $status["dir_$dir"] = ['status' => 'warning', 'message' => "Diretório $dir sem permissão de escrita"];
    }
}

$page_title = 'Instalação - PetCare';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12 px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Verificação do Sistema PetCare</h1>
                <p class="text-gray-600 mt-2">Status da instalação e configuração</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="grid gap-4">
                    <?php foreach ($status as $key => $item): ?>
                        <div class="flex items-center justify-between p-4 rounded-lg <?php 
                            echo $item['status'] === 'success' ? 'bg-green-50 border border-green-200' : 
                                ($item['status'] === 'warning' ? 'bg-yellow-50 border border-yellow-200' : 'bg-red-50 border border-red-200'); 
                        ?>">
                            <div class="flex items-center">
                                <span class="text-2xl mr-3">
                                    <?php echo $item['status'] === 'success' ? '✅' : ($item['status'] === 'warning' ? '⚠️' : '❌'); ?>
                                </span>
                                <span class="font-medium"><?php echo ucfirst(str_replace('_', ' ', $key)); ?></span>
                            </div>
                            <span class="text-sm text-gray-600"><?php echo $item['message']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-8 text-center">
                    <a href="index.php" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        Ir para o Site
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
