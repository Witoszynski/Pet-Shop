<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Pet Shop - Banho e Tosa'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d97706;
            --secondary: #ec4899;
            --background: #ffffff;
            --foreground: #374151;
            --card: #fefce8;
            --accent: #ec4899;
        }
        
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
        .font-body { font-family: 'DM Sans', sans-serif; }
        .bg-primary { background-color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .bg-card { background-color: var(--card); }
        .text-primary { color: var(--primary); }
        .text-secondary { color: var(--secondary); }
        .border-primary { border-color: var(--primary); }
    </style>
</head>
<body class="font-body bg-white text-gray-700">
    <header class="bg-white shadow-sm border-b">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-xl">🐾</span>
                    </div>
                    <h1 class="font-heading font-bold text-2xl text-primary">PetCare</h1>
                </div>
                
                <div class="hidden md:flex space-x-6">
                    <a href="index.php" class="hover:text-primary transition-colors">Início</a>
                    <a href="servicos.php" class="hover:text-primary transition-colors">Serviços</a>
                    <a href="agendamento.php" class="hover:text-primary transition-colors">Agendar</a>
                    <a href="sobre.php" class="hover:text-primary transition-colors">Sobre</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-sm">Olá, <?php echo $_SESSION['user_nome']; ?></span>
                        <?php if ($_SESSION['user_tipo'] === 'admin'): ?>
                            <a href="admin/dashboard.php" class="bg-secondary text-white px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Admin</a>
                        <?php endif; ?>
                        <a href="meus-agendamentos.php" class="text-primary hover:underline">Meus Agendamentos</a>
                        <a href="logout.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">Sair</a>
                    <?php else: ?>
                        <a href="login.php" class="text-primary hover:underline">Entrar</a>
                        <a href="registro.php" class="bg-primary text-white px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Cadastrar</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
