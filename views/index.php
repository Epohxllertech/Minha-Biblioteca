<?php
// ============================================
// views/index.php - Lista de Livros
// ============================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Minha Biblioteca</title>
    <style>
        /* Reset e estilos gerais */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        /* Cabeçalho */
        h1 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .total-books {
            font-size: 16px;
            color: #718096;
            font-weight: normal;
        }
        
        /* Mensagens */
        .mensagem {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            animation: slideDown 0.5s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .mensagem-sucesso {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        .mensagem-erro {
            background: #fed7d7;
            color: #9b2c2c;
            border: 1px solid #fc8181;
        }
        
        /* Botões */
        .btn-adicionar {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: all 0.3s;
            font-weight: bold;
        }
        .btn-adicionar:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background: #f7f7ff;
        }
        
        /* Ações */
        .acoes {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-editar, .btn-deletar {
            padding: 5px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
            display: inline-block;
        }
        .btn-editar {
            background: #48bb78;
            color: white;
        }
        .btn-editar:hover {
            background: #38a169;
            transform: scale(1.05);
        }
        .btn-deletar {
            background: #fc8181;
            color: white;
        }
        .btn-deletar:hover {
            background: #f56565;
            transform: scale(1.05);
        }
        
        /* Estado vazio */
        .vazio {
            text-align: center;
            color: #a0aec0;
            padding: 60px 20px;
        }
        .vazio .icone {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .vazio .link {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .vazio .link:hover {
            text-decoration: underline;
        }
        
        /* Responsivo */
        @media (max-width: 768px) {
            .container { padding: 15px; }
            table { font-size: 14px; }
            th, td { padding: 8px 10px; }
            .acoes { flex-direction: column; gap: 5px; }
            .btn-editar, .btn-deletar { text-align: center; }
        }
        
        /* Footer */
        .footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 14px;
            text-align: center;
        }
        .footer span {
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            📚 Minha Biblioteca
            <span class="total-books">
                <?php if (isset($total_livros) && $total_livros > 0): ?>
                    📊 <?= $total_livros ?> livro(s)
                <?php endif; ?>
            </span>
        </h1>
        
        <!-- 🔴 CORREÇÃO: Exibir mensagens da SESSION -->
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="mensagem mensagem-<?= $_SESSION['tipo_mensagem'] ?? 'sucesso' ?>">
                <?= htmlspecialchars($_SESSION['mensagem']) ?>
            </div>
            <?php 
            // Limpar mensagem após exibir
            unset($_SESSION['mensagem']);
            unset($_SESSION['tipo_mensagem']);
            ?>
        <?php endif; ?>
        
        <!-- 🔴 CORREÇÃO: Botão para adicionar usando index.php -->
        <a href="/minha-biblioteca/index.php?acao=adicionar" class="btn-adicionar">
            ➕ Adicionar Livro
        </a>
        
        <!-- Tabela de livros -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Ano</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!isset($livros) || empty($livros)): ?>
                    <tr>
                        <td colspan="5" class="vazio">
                            <div class="icone">📭</div>
                            <p style="font-size: 18px; margin-bottom: 15px;">
                                Nenhum livro cadastrado ainda.
                            </p>
                            <a href="/minha-biblioteca/index.php?acao=adicionar" class="link">
                                ➕ Clique aqui para adicionar o primeiro livro!
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars($livro['id']) ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($livro['titulo']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($livro['autor']) ?></td>
                            <td><?= htmlspecialchars($livro['ano_publicacao']) ?></td>
                            <td>
                                <div class="acoes">
                                    <!-- 🔴 CORREÇÃO: Links usando index.php -->
                                    <a href="/minha-biblioteca/index.php?acao=editar&id=<?= $livro['id'] ?>" 
                                       class="btn-editar">
                                       ✏️ Editar
                                    </a>
                                    <a href="/minha-biblioteca/index.php?acao=deletar&id=<?= $livro['id'] ?>" 
                                       class="btn-deletar"
                                       onclick="return confirm('⚠️ Tem certeza que deseja excluir o livro \'<?= addslashes($livro['titulo']) ?>\'? Esta ação não pode ser desfeita.')">
                                       🗑️ Deletar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="footer">
            <span>📚 Minha Biblioteca</span> &bull; Sistema desenvolvido com PHP e MySQL
        </div>
    </div>
</body>
</html>