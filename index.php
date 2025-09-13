<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

$page_title = 'PetCare - Banho e Tosa Profissional';
include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-amber-50 to-pink-50 py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="font-heading font-bold text-5xl md:text-6xl text-gray-800 mb-6">
                Cuidamos do seu <span class="text-primary">Pet</span> com <span class="text-secondary">Amor</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Serviços profissionais de banho e tosa para deixar seu melhor amigo sempre limpo, cheiroso e feliz.
            </p>
            <div class="space-x-4">
                <a href="agendamento.php" class="bg-primary text-white px-8 py-4 rounded-lg text-lg font-semibold hover:opacity-90 transition-opacity inline-block">
                    Agendar Agora
                </a>
                <a href="servicos.php" class="bg-white text-primary border-2 border-primary px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary hover:text-white transition-colors inline-block">
                    Ver Serviços
                </a>
            </div>
        </div>
    </section>

    <!-- Serviços em Destaque -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="font-heading font-bold text-4xl text-center mb-12">Nossos Serviços</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-card rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-2xl">🛁</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-2">Banho Simples</h3>
                    <p class="text-gray-600 mb-4">Banho com shampoo neutro e secagem completa</p>
                    <p class="text-primary font-bold text-lg">R$ 25,00</p>
                </div>
                
                <div class="bg-card rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-2xl">✂️</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-2">Banho e Tosa</h3>
                    <p class="text-gray-600 mb-4">Banho completo com tosa higiênica</p>
                    <p class="text-secondary font-bold text-lg">R$ 45,00</p>
                </div>
                
                <div class="bg-card rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-2xl">🎨</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-2">Tosa Completa</h3>
                    <p class="text-gray-600 mb-4">Tosa artística com banho incluído</p>
                    <p class="text-primary font-bold text-lg">R$ 65,00</p>
                </div>
                
                <div class="bg-card rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-2xl">💊</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-2">Banho Medicinal</h3>
                    <p class="text-gray-600 mb-4">Banho com produtos específicos</p>
                    <p class="text-secondary font-bold text-lg">R$ 35,00</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Por que nos escolher -->
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <h2 class="font-heading font-bold text-4xl text-center mb-12">Por que nos escolher?</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-3xl">❤️</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-4">Amor pelos Animais</h3>
                    <p class="text-gray-600">Nossa equipe é apaixonada por pets e trata cada um com carinho especial.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-3xl">🏆</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-4">Profissionais Qualificados</h3>
                    <p class="text-gray-600">Tosadores certificados com mais de 10 anos de experiência.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-white text-3xl">🛡️</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-4">Produtos de Qualidade</h3>
                    <p class="text-gray-600">Utilizamos apenas produtos premium, seguros para a pele do seu pet.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
