<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - SENAI</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div>
                    <div class="logo-area">
                        <div class="logo-senai">SENAI</div>
                        <span>| FÉLIX GUISARD</span>
                    </div>
                    <h1>Editar Produto</h1>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="form-container">
            <form method="POST" action="index.php?acao=atualizar&id=<?php echo $produto['id']; ?>">
                <div class="form-group">
                    <label>Nome do Produto</label>
                    <input type="text" name="nome" required value="<?php echo htmlspecialchars($produto['nome']); ?>">
                </div>

                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" required value="<?php echo $produto['preco']; ?>">
                </div>

                <div class="form-group">
                    <label>Categoria</label>
                    <select name="categoria" required>
                        <option value="">Selecione...</option>
                        <option value="Calçados" <?php echo $produto['categoria'] == 'Calçados' ? 'selected' : ''; ?>>Calçados</option>
                        <option value="Bolas" <?php echo $produto['categoria'] == 'Bolas' ? 'selected' : ''; ?>>Bolas</option>
                        <option value="Uniformes" <?php echo $produto['categoria'] == 'Uniformes' ? 'selected' : ''; ?>>Uniformes</option>
                        <option value="Acessórios" <?php echo $produto['categoria'] == 'Acessórios' ? 'selected' : ''; ?>>Acessórios</option>
                        <option value="Equipamentos" <?php echo $produto['categoria'] == 'Equipamentos' ? 'selected' : ''; ?>>Equipamentos</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="index.php?acao=listar" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Atualizar Produto</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>© 2024 SENAI Félix Guisard - Sistema de Gerenciamento MVC</p>
        </div>
    </footer>
</body>
</html>