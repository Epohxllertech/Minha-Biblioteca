<?php
// ============================================
// views/form-editar.php - Formulário de Edição
// ============================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✏️ Editar Livro</title>
    <style>
        /* Reset e estilos gerais */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* Cabeçalho */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header .icone {
            font-size: 48px;
            display: block;
            margin-bottom: 10px;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        .header .id-livro {
            display: inline-block;
            background: #edf2f7;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 14px;
            color: #4a5568;
            margin-top: 5px;
        }
        
        /* Mensagens */
        .mensagem-erro {
            background: #fed7d7;
            color: #9b2c2c;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fc8181;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Formulário */
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #2d3748;
            font-weight: 600;
            font-size: 14px;
        }
        label .obrigatorio {
            color: #fc8181;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            font-family: inherit;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }
        input::placeholder {
            color: #a0aec0;
        }
        
        /* Botões */
        .botoes {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            font-family: inherit;
        }
        .btn-salvar {
            background: #48bb78;
            color: white;
        }
        .btn-salvar:hover {
            background: #38a169;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.4);
        }
        .btn-cancelar {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-cancelar:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }
        
        /* Responsivo */
        @media (max-width: 480px) {
            .container { padding: 25px; }
            .botoes { flex-direction: column; }
            .header h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cabeçalho -->
        <div class="header">
            <span class="icone">✏️</span>
            <h1>Editar Livro</h1>
            <?php if (isset($livro) && $livro): ?>
                <span class="id-livro">ID #<?= htmlspecialchars($livro['id'] ?? '') ?></span>
            <?php endif; ?>
        </div>
        
        <!-- 🔴 CORREÇÃO 1: Verificar se o livro existe -->
        <?php if (!isset($livro) || !$livro): ?>
            <div class="mensagem-erro">
                <span style="font-size: 20px;">⚠️</span>
                Livro não encontrado!
            </div>
            <div class="botoes" style="margin-top: 20px;">
                <a href="/minha-biblioteca/" class="btn btn-cancelar">↩️ Voltar para a lista</a>
            </div>
        <?php else: ?>
            <!-- Exibir erros -->
            <?php if (isset($erro)): ?>
                <div class="mensagem-erro">
                    <span style="font-size: 20px;">❌</span>
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>
            
            <!-- 🔴 CORREÇÃO 2: Formulário com action correto -->
            <form method="POST" action="/minha-biblioteca/index.php?acao=editar&id=<?= $livro['id'] ?>">
                <div class="form-group">
                    <label for="titulo">
                        Título do Livro <span class="obrigatorio">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="titulo" 
                        name="titulo" 
                        required 
                        placeholder="Ex: O Senhor dos Anéis"
                        value="<?= htmlspecialchars($livro['titulo'] ?? '') ?>"
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label for="autor">
                        Autor <span class="obrigatorio">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="autor" 
                        name="autor" 
                        required 
                        placeholder="Ex: J.R.R. Tolkien"
                        value="<?= htmlspecialchars($livro['autor'] ?? '') ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="ano">
                        Ano de Publicação <span class="obrigatorio">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="ano" 
                        name="ano" 
                        required 
                        placeholder="Ex: 1954" 
                        min="1000" 
                        max="<?= date('Y') ?>"
                        value="<?= htmlspecialchars($livro['ano_publicacao'] ?? '') ?>"
                    >
                </div>
                
                <div class="botoes">
                    <button type="submit" class="btn btn-salvar">💾 Atualizar Livro</button>
                    <a href="/minha-biblioteca/" class="btn btn-cancelar">↩️ Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>