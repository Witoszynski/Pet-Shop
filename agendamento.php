<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

// Verificar se está logado
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Buscar serviços disponíveis
$query = "SELECT * FROM servicos WHERE ativo = 1 ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {
    $servico_id = $_POST['servico_id'] ?? '';
    $data_agendamento = $_POST['data_agendamento'] ?? '';
    $hora_agendamento = $_POST['hora_agendamento'] ?? '';
    $nome_pet = $_POST['nome_pet'] ?? '';
    $raca_pet = $_POST['raca_pet'] ?? '';
    $observacoes = $_POST['observacoes'] ?? '';
    
    if ($servico_id && $data_agendamento && $hora_agendamento && $nome_pet) {
        $datetime = $data_agendamento . ' ' . $hora_agendamento;
        
        $query = "INSERT INTO agendamentos (usuario_id, servico_id, data_agendamento, nome_pet, raca_pet, observacoes) 
                  VALUES (:usuario_id, :servico_id, :data_agendamento, :nome_pet, :raca_pet, :observacoes)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':usuario_id', $_SESSION['user_id']);
        $stmt->bindParam(':servico_id', $servico_id);
        $stmt->bindParam(':data_agendamento', $datetime);
        $stmt->bindParam(':nome_pet', $nome_pet);
        $stmt->bindParam(':raca_pet', $raca_pet);
        $stmt->bindParam(':observacoes', $observacoes);
        
        if ($stmt->execute()) {
            $success = 'Agendamento realizado com sucesso!';
        } else {
            $error = 'Erro ao realizar agendamento. Tente novamente.';
        }
    } else {
        $error = 'Por favor, preencha todos os campos obrigatórios.';
    }
}

$page_title = 'Agendar Serviço - PetCare';
include 'includes/header.php';
?>

<main class="py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <h1 class="font-heading font-bold text-4xl text-gray-900 mb-4">Agendar Serviço</h1>
            <p class="text-gray-600">Escolha o melhor horário para cuidar do seu pet</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-8">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="servico_id" class="block text-sm font-medium text-gray-700 mb-2">Serviço *</label>
                        <select id="servico_id" name="servico_id" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary">
                            <option value="">Selecione um serviço</option>
                            <?php foreach ($servicos as $servico): ?>
                                <option value="<?php echo $servico['id']; ?>">
                                    <?php echo $servico['nome']; ?> - R$ <?php echo number_format($servico['preco'], 2, ',', '.'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label for="nome_pet" class="block text-sm font-medium text-gray-700 mb-2">Nome do Pet *</label>
                        <input id="nome_pet" name="nome_pet" type="text" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="data_agendamento" class="block text-sm font-medium text-gray-700 mb-2">Data *</label>
                        <input id="data_agendamento" name="data_agendamento" type="date" required 
                               min="<?php echo date('Y-m-d'); ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary">
                    </div>
                    
                    <div>
                        <label for="hora_agendamento" class="block text-sm font-medium text-gray-700 mb-2">Horário *</label>
                        <select id="hora_agendamento" name="hora_agendamento" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary">
                            <option value="">Selecione um horário</option>
                            <option value="08:00">08:00</option>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label for="raca_pet" class="block text-sm font-medium text-gray-700 mb-2">Raça do Pet</label>
                    <input id="raca_pet" name="raca_pet" type="text" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary">
                </div>
                
                <div>
                    <label for="observacoes" class="block text-sm font-medium text-gray-700 mb-2">Observações</label>
                    <textarea id="observacoes" name="observacoes" rows="3" 
                              placeholder="Alguma informação especial sobre seu pet?"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary focus:border-primary"></textarea>
                </div>
                
                <button type="submit" 
                        class="w-full bg-primary text-white py-3 px-6 rounded-md hover:opacity-90 transition-opacity font-semibold text-lg">
                    Confirmar Agendamento
                </button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
