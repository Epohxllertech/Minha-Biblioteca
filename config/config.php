<?php
// ============================================
// config/config.php - Configurações do Sistema
// ============================================

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'biblioteca_db');
define('DB_CHARSET', 'utf8mb4');

// Configurações do sistema
define('SITE_NAME', 'Minha Biblioteca');
define('SITE_URL', '/minha-biblioteca/');

// Tentar conectar ao banco de dados
try {
    // Criar a string de conexão DSN
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    // Criar a conexão PDO
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Configurar para mostrar erros (útil para aprendizado)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configurar para retornar arrays associativos por padrão
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Configurar para emular prepares (mais compatível)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch (PDOException $erro) {
    // Se der erro, mostrar mensagem amigável
    die("❌ Erro de conexão com o banco de dados:<br><br>" . 
        "Mensagem: " . $erro->getMessage() . "<br><br>" .
        "Verifique se o MySQL está rodando no Laragon.");
}
?>