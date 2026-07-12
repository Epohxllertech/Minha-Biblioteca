<?php
// ============================================
// controllers/LivroController.php - Controlador
// ============================================

require_once __DIR__ . '/../models/LivroModel.php';

class LivroController {
    private $model;
    
    /**
     * Construtor - cria o Model
     */
    public function __construct($pdo) {
        if (!$pdo) {
            throw new Exception('❌ Conexão com banco de dados não fornecida!');
        }
        $this->model = new LivroModel($pdo);
    }
    
    /**
     * Ação: Mostrar a lista de livros (Página inicial)
     */
    public function index() {
        try {
            // Buscar todos os livros
            $livros = $this->model->listarTodos();
            
            // Contar total de livros
            $total_livros = $this->model->contar();
            
        } catch (Exception $e) {
            $livros = [];
            $total_livros = 0;
            $erro = $e->getMessage();
        }
        
        // Incluir a View
        include __DIR__ . '/../views/index.php';
    }
    
    /**
     * Ação: Adicionar um livro
     */
    public function adicionar() {
        $erro = null;
        $sucesso = null;
        
        // Verificar se veio um POST (formulário enviado)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Pegar os dados do formulário
            $titulo = trim($_POST['titulo'] ?? '');
            $autor = trim($_POST['autor'] ?? '');
            $ano = (int)($_POST['ano'] ?? 0);
            
            // Validar dados
            if (empty($titulo)) {
                $erro = '❌ O título é obrigatório!';
            } elseif (empty($autor)) {
                $erro = '❌ O autor é obrigatório!';
            } elseif ($ano < 1000 || $ano > 2024) {
                $erro = '❌ O ano deve estar entre 1000 e 2024!';
            } else {
                try {
                    // Tentar adicionar
                    $this->model->adicionar($titulo, $autor, $ano);
                    
                    // Mensagem de sucesso
                    $_SESSION['mensagem'] = '✅ Livro "' . htmlspecialchars($titulo) . '" adicionado com sucesso!';
                    $_SESSION['tipo_mensagem'] = 'sucesso';
                    
                    // Redirecionar para a lista
                    header('Location: /minha-biblioteca/');
                    exit;
                    
                } catch (Exception $e) {
                    $erro = '❌ Erro ao salvar: ' . $e->getMessage();
                }
            }
        }
        
        // Se não for POST ou tiver erro, mostrar formulário
        include __DIR__ . '/../views/form-adicionar.php';
    }
    
    /**
     * Ação: Editar um livro
     */
    public function editar($id) {
        $erro = null;
        $sucesso = null;
        
        // Validar o ID
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: /minha-biblioteca/');
            exit;
        }
        
        // Buscar o livro
        $livro = $this->model->buscarPorId($id);
        
        // Verificar se o livro existe
        if (!$livro) {
            $_SESSION['mensagem'] = '❌ Livro não encontrado!';
            $_SESSION['tipo_mensagem'] = 'erro';
            header('Location: /minha-biblioteca/');
            exit;
        }
        
        // Se veio POST, atualizar
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $autor = trim($_POST['autor'] ?? '');
            $ano = (int)($_POST['ano'] ?? 0);
            
            // Validar dados
            if (empty($titulo)) {
                $erro = '❌ O título é obrigatório!';
            } elseif (empty($autor)) {
                $erro = '❌ O autor é obrigatório!';
            } elseif ($ano < 1000 || $ano > 2024) {
                $erro = '❌ O ano deve estar entre 1000 e 2024!';
            } else {
                try {
                    // Tentar atualizar
                    $this->model->atualizar($id, $titulo, $autor, $ano);
                    
                    $_SESSION['mensagem'] = '✅ Livro "' . htmlspecialchars($titulo) . '" atualizado com sucesso!';
                    $_SESSION['tipo_mensagem'] = 'sucesso';
                    
                    header('Location: /minha-biblioteca/');
                    exit;
                    
                } catch (Exception $e) {
                    $erro = '❌ Erro ao atualizar: ' . $e->getMessage();
                }
            }
        }
        
        // Mostrar formulário com os dados do livro
        include __DIR__ . '/../views/form-editar.php';
    }
    
    /**
     * Ação: Deletar um livro
     */
    public function deletar($id) {
        // Validar o ID
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: /minha-biblioteca/');
            exit;
        }
        
        try {
            // Buscar o livro para mostrar o nome na mensagem
            $livro = $this->model->buscarPorId($id);
            $titulo = $livro['titulo'] ?? 'desconhecido';
            
            // Deletar
            $this->model->deletar($id);
            
            $_SESSION['mensagem'] = '✅ Livro "' . htmlspecialchars($titulo) . '" removido com sucesso!';
            $_SESSION['tipo_mensagem'] = 'sucesso';
            
        } catch (Exception $e) {
            $_SESSION['mensagem'] = '❌ Erro ao deletar: ' . $e->getMessage();
            $_SESSION['tipo_mensagem'] = 'erro';
        }
        
        header('Location: /minha-biblioteca/');
        exit;
    }
}
?>