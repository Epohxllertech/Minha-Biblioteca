<?php
// ============================================
// models/LivroModel.php - Modelo de Livros
// ============================================

class LivroModel {
    private $pdo;
    
    /**
     * Construtor - recebe a conexão com o banco
     */
    public function __construct($pdo) {
        if (!$pdo) {
            throw new Exception('❌ Conexão com banco de dados não fornecida para o Model!');
        }
        $this->pdo = $pdo;
    }
    
    /**
     * Lista todos os livros cadastrados
     * @return array Lista de livros
     */
    public function listarTodos() {
        try {
            $sql = "SELECT * FROM livros ORDER BY id DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Adiciona um novo livro
     * @param string $titulo Título do livro
     * @param string $autor Nome do autor
     * @param int $ano Ano de publicação
     * @return bool True se adicionou com sucesso
     */
    public function adicionar($titulo, $autor, $ano) {
        try {
            $sql = "INSERT INTO livros (titulo, autor, ano_publicacao) VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$titulo, $autor, $ano]);
        } catch (PDOException $e) {
            throw new Exception('Erro ao adicionar livro: ' . $e->getMessage());
        }
    }
    
    /**
     * Busca um livro pelo ID
     * @param int $id ID do livro
     * @return array|null Dados do livro ou null se não encontrado
     */
    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM livros WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * Atualiza os dados de um livro
     * @param int $id ID do livro
     * @param string $titulo Novo título
     * @param string $autor Novo autor
     * @param int $ano Novo ano
     * @return bool True se atualizou com sucesso
     */
    public function atualizar($id, $titulo, $autor, $ano) {
        try {
            $sql = "UPDATE livros SET titulo = ?, autor = ?, ano_publicacao = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$titulo, $autor, $ano, $id]);
        } catch (PDOException $e) {
            throw new Exception('Erro ao atualizar livro: ' . $e->getMessage());
        }
    }
    
    /**
     * Deleta um livro
     * @param int $id ID do livro
     * @return bool True se deletou com sucesso
     */
    public function deletar($id) {
        try {
            $sql = "DELETE FROM livros WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            throw new Exception('Erro ao deletar livro: ' . $e->getMessage());
        }
    }
    
    /**
     * Conta quantos livros existem
     * @return int Número de livros
     */
    public function contar() {
        try {
            $sql = "SELECT COUNT(*) as total FROM livros";
            $stmt = $this->pdo->query($sql);
            $resultado = $stmt->fetch();
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
}
?>