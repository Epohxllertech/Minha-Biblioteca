<?php
// ============================================
// views/form-adicionar.php - Formulário de Adição
// ============================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Adicionar Livro</title>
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
        .header p {
            color: #718096;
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
            background: #667eea;
            color: white;
        }
        .btn-salvar:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-cancelar {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-cancelar:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }
        
        /* Dica */
        .dica {
            background: #ebf8ff;
            border: 1px solid #bee3f8;
            border-radius: 8px;
            padding: 12px 15px;
            margin-top: 20px;
            color: #2a4365;
            font-size: 14px;
        }
        .dica strong {
            color: #2b6cb0;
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
            <span class="icone">📚</span>
            <h1>Adicionar Livro</h1>
            <p>Preencha os dados abaixo para cadastrar um novo livro</p>
        </div>
        
        <!-- Exibir erros -->
        <?php if (isset($erro)): ?>
            <div class="mensagem-erro">
                <span style="font-size: 20px;">❌</span>
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>
        
        <!-- 🔴 CORREÇÃO: Formulário apontando para index.php -->
        <form method="POST" action="/minha-biblioteca/index.php?acao=adicionar">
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
                    value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>"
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
                    value="<?= htmlspecialchars($_POST['autor'] ?? '') ?>"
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
                    value="<?= htmlspecialchars($_POST['ano'] ?? '') ?>"
                >
            </div>
            
            <div class="botoes">
                <button type="submit" class="btn btn-salvar">💾 Salvar Livro</button>
                <a href="/minha-biblioteca/" class="btn btn-cancelar">↩️ Cancelar</a>
            </div>
        </form>
        
        <div class="dica">
            💡 <strong>Dica:</strong> Todos os campos com <span style="color: #fc8181;">*</span> são obrigatórios.
        </div>
    </div>
</body>
</html>