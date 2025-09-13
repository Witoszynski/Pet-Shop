# Pet Shop - Sistema de Banho e Tosa

Sistema completo de pet shop desenvolvido em PHP com MySQL, focado em serviços de banho e tosa.

## Funcionalidades

### Para Clientes:
- Cadastro e login de usuários
- Visualização de serviços disponíveis
- Agendamento de serviços online
- Acompanhamento de agendamentos

### Para Administradores:
- Painel administrativo
- Gerenciamento de serviços
- Controle de agendamentos
- Relatórios

## Requisitos do Sistema

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache/Nginx)
- Extensões PHP: PDO, PDO_MySQL

## Instalação

1. **Configurar Banco de Dados:**
   - Importe o arquivo `database/schema.sql` no seu MySQL
   - Edite as configurações em `config/database.php`

2. **Configurar Servidor:**
   - Coloque os arquivos na pasta do seu servidor web
   - Configure as permissões necessárias

3. **Acesso Inicial:**
   - Admin: admin@petshop.com / password
   - Crie novos usuários através do cadastro

## Estrutura do Projeto

\`\`\`
/
├── config/
│   └── database.php          # Configurações do banco
├── includes/
│   ├── auth.php             # Sistema de autenticação
│   ├── header.php           # Cabeçalho das páginas
│   └── footer.php           # Rodapé das páginas
├── database/
│   └── schema.sql           # Estrutura do banco
├── admin/                   # Painel administrativo
├── index.php               # Página inicial
├── login.php               # Login de usuários
├── registro.php            # Cadastro de usuários
├── agendamento.php         # Agendamento de serviços
└── logout.php              # Logout
\`\`\`

## Personalização

### Cores e Design:
- Edite as variáveis CSS no arquivo `includes/header.php`
- Personalize as cores principais: `--primary` e `--secondary`

### Serviços:
- Adicione novos serviços diretamente no banco de dados
- Ou use o painel administrativo (quando implementado)

## Segurança

- Senhas são criptografadas com `password_hash()`
- Proteção contra SQL Injection com PDO
- Validação de sessões
- Sanitização de dados de entrada

## Suporte

Para dúvidas ou problemas:
1. Verifique os logs de erro do PHP
2. Confirme as configurações do banco de dados
3. Teste as permissões de arquivo

## Próximas Funcionalidades

- Painel administrativo completo
- Sistema de notificações
- Integração com WhatsApp
- Relatórios avançados
- Sistema de avaliações
