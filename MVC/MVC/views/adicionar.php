<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Produto - SENAI</title>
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
                    <h1>Adicionar Novo Produto</h1>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="form-container">
            <form method="POST" action="index.php?acao=criar">
                <div class="form-group">
                    <label>Nome do Produto</label>
                    <input type="text" name="nome" required placeholder="Ex: Chuteira Nike Mercurial">
                </div>

                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label>Categoria</label>
                    <select name="categoria" required>
                        <option value="">Selecione...</option>
                        <option value="Calçados">Calçados</option>
                        <option value="Bolas">Bolas</option>
                        <option value="Uniformes">Uniformes</option>
                        <option value="Acessórios">Acessórios</option>
                        <option value="Equipamentos">Equipamentos</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="index.php?acao=listar" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Adicionar Produto</button>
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