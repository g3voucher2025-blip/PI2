<?php

// Script interativo para configurar o banco de dados
// Execute: php configure_database.php

echo "=== Configurador de Banco de Dados ===\n\n";

// Ler o arquivo .env atual
$envFile = '.env';
$envContent = file_exists($envFile) ? file_get_contents($envFile) : '';

// Extrair valores atuais
preg_match('/DB_USERNAME=(.+)/', $envContent, $usernameMatch);
preg_match('/DB_PASSWORD=(.+)/', $envContent, $passwordMatch);
preg_match('/DB_DATABASE=(.+)/', $envContent, $databaseMatch);

$currentUsername = trim($usernameMatch[1] ?? 'root');
$currentPassword = trim($passwordMatch[1] ?? '');
$currentDatabase = trim($databaseMatch[1] ?? 'hospital_db');

echo "Configuração atual:\n";
echo "  Username: $currentUsername\n";
echo "  Password: " . (empty($currentPassword) ? '(vazio)' : '***') . "\n";
echo "  Database: $currentDatabase\n\n";

echo "Vamos testar a conexão...\n\n";

// Testar diferentes configurações
$configs = [
    ['user' => $currentUsername, 'pass' => $currentPassword, 'desc' => 'Configuração atual'],
    ['user' => 'root', 'pass' => '', 'desc' => 'Root sem senha'],
    ['user' => 'root', 'pass' => 'root', 'desc' => 'Root com senha "root"'],
];

$connected = false;
$workingConfig = null;

foreach ($configs as $config) {
    echo "Testando: {$config['desc']}...\n";
    
    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;port=3306",
            $config['user'],
            $config['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        echo "✅ Conexão bem-sucedida com {$config['desc']}!\n";
        
        // Criar banco se não existir
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $currentDatabase CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✅ Banco de dados '$currentDatabase' verificado/criado!\n\n";
        
        $connected = true;
        $workingConfig = $config;
        break;
        
    } catch (PDOException $e) {
        echo "❌ Falhou: " . $e->getMessage() . "\n\n";
    }
}

if (!$connected) {
    echo "\n❌ Nenhuma configuração funcionou!\n";
    echo "\nPor favor, verifique:\n";
    echo "1. Se o MySQL está rodando\n";
    echo "2. Se você conhece a senha do usuário root\n";
    echo "3. Tente criar um novo usuário MySQL:\n";
    echo "   CREATE USER 'hospital_user'@'localhost' IDENTIFIED BY 'senha123';\n";
    echo "   GRANT ALL PRIVILEGES ON hospital_db.* TO 'hospital_user'@'localhost';\n";
    echo "   FLUSH PRIVILEGES;\n";
    exit(1);
}

// Atualizar .env com a configuração que funcionou
if ($workingConfig['user'] !== $currentUsername || $workingConfig['pass'] !== $currentPassword) {
    echo "Atualizando arquivo .env...\n";
    
    $envContent = preg_replace('/DB_USERNAME=.+/', "DB_USERNAME={$workingConfig['user']}", $envContent);
    $envContent = preg_replace('/DB_PASSWORD=.+/', "DB_PASSWORD={$workingConfig['pass']}", $envContent);
    
    file_put_contents($envFile, $envContent);
    echo "✅ Arquivo .env atualizado!\n\n";
}

echo "✅ Configuração concluída com sucesso!\n";
echo "Agora você pode executar: php artisan migrate --seed\n";

