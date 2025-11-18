<?php

// Script para testar conexão com MySQL
// Execute: php test_connection.php

$host = '127.0.0.1';
$port = 3306;
$database = 'hospital_db';
$username = 'root';
$password = '2111'; // Altere se necessário

echo "Testando conexão MySQL...\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Database: $database\n";
echo "Username: $username\n";
echo "Password: " . (empty($password) ? '(vazio)' : '***') . "\n\n";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✅ Conexão com MySQL estabelecida com sucesso!\n\n";
    
    // Verificar se o banco existe
    $stmt = $pdo->query("SHOW DATABASES LIKE '$database'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "✅ Banco de dados '$database' existe!\n";
    } else {
        echo "❌ Banco de dados '$database' NÃO existe!\n";
        echo "Criando banco de dados...\n";
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✅ Banco de dados criado com sucesso!\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "\n\n";
    echo "Possíveis soluções:\n";
    echo "1. Verifique se o MySQL está rodando\n";
    echo "2. Verifique se a senha está correta\n";
    echo "3. Tente sem senha (deixe DB_PASSWORD vazio no .env)\n";
    echo "4. Verifique se o usuário 'root' tem permissões\n";
    exit(1);
}

echo "\n✅ Tudo pronto! Agora você pode executar: php artisan migrate --seed\n";

