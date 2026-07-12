<?php
// ============================================
// index.php - Ponto de entrada do sistema
// ============================================

// Iniciar sessão para mensagens flash
session_start();

// Definir o caminho base do projeto
define('BASE_PATH', __DIR__);

// Incluir a configuração do banco
require_once BASE_PATH . '/config/config.php';

// Verificar se a conexão foi estabelecida
if (!isset($pdo)) {
    die('❌ Erro: Não foi possível conectar ao banco de dados.');
}

// Incluir o Controller
require_once BASE_PATH . '/controllers/LivroController.php';

// Criar o Controller
try {
    $controller = new LivroController($pdo);
} catch (Exception $e) {
    die('❌ Erro ao iniciar o sistema: ' . $e->getMessage());
}

// Verificar qual ação o usuário quer
$acao = $_GET['acao'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Executar a ação correta
try {
    switch ($acao) {
        case 'adicionar':
            $controller->adicionar();
            break;
            
        case 'editar':
            if ($id && $id > 0) {
                $controller->editar($id);
            } else {
                header('Location: /minha-biblioteca/');
                exit;
            }
            break;
            
        case 'deletar':
            if ($id && $id > 0) {
                $controller->deletar($id);
            } else {
                header('Location: /minha-biblioteca/');
                exit;
            }
            break;
            
        case 'index':
        default:
            $controller->index();
            break;
    }
} catch (Exception $e) {
    // Se algum erro acontecer, mostrar mensagem amigável
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>❌ Erro no Sistema</title>
        <style>
            body {
                font-family: 'Segoe UI', Arial, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
                padding: 20px;
            }
            .container {
                max-width: 600px;
                background: white;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                text-align: center;
            }
            h2 { color: #9b2c2c; margin-top: 0; }
            .erro { color: #721c24; background: #f8d7da; padding: 15px; border-radius: 8px; border: 1px solid #f5c6cb; }
            .btn {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 25px;
                background: #667eea;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                transition: all 0.3s;
            }
            .btn:hover { background: #5a67d8; transform: translateY(-2px); }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>❌ Ops! Algo deu errado</h2>
            <div class="erro">
                <strong>Mensagem:</strong> <?= htmlspecialchars($e->getMessage()) ?>
            </div>
            <a href="/minha-biblioteca/" class="btn">↩️ Voltar para a lista</a>
        </div>
    </body>
    </html>
    <?php
}
?>