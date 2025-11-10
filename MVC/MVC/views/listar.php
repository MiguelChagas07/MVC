<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Produtos - SENAI</title>
    <link rel="stylesheet" href="assets/style.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <h1>Gerenciamento de Produtos</h1>
                    <p class="subtitle">Futsal • Futebol • Kings League Brasil</p>
                </div>
            </div>
        </div>
    </header>

    <main class="container">

        <div class="actions-bar">
            <h2>Produtos Cadastrados (<?php echo count($produtos); ?>)</h2>
            <a href="index.php?acao=adicionar" class="btn btn-primary">+ Novo Produto</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($produtos)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Nenhum produto cadastrado</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($produtos as $produto): ?>
                            <tr>
                                <td>#<?php echo $produto['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($produto['nome']); ?></strong></td>
                                <td class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                                <td><span class="badge"><?php echo htmlspecialchars($produto['categoria']); ?></span></td>
                                <td class="text-center">
                                    <a href="index.php?acao=editar&id=<?php echo $produto['id']; ?>" 
                                       class="btn btn-sm btn-warning">Editar</a>
                                    <a href="#" 
                                       class="btn btn-sm btn-danger"
                                       onclick="confirmarExclusao(<?php echo $produto['id']; ?>)">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>© 2024 SENAI Félix Guisard - Sistema de Gerenciamento MVC</p>
            <p class="small">Desenvolvido com PHP • MySQL • PDO</p>
        </div>
    </footer>

    <!-- Script do SweetAlert -->
    <script>
        // 🔥 Confirmação de exclusão com SweetAlert
        function confirmarExclusao(id) {
            Swal.fire({
                title: 'Tem certeza?',
                text: 'Essa ação não poderá ser desfeita!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                background: '#f5f7fa',   // Fundo claro
                color: '#1a1a1a',        // Texto escuro
                iconColor: '#0fff03ff'     // Ícone dourado
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php?acao=excluir&id=' + id;
                }
            });
        }

        // 🔔 Mensagens de sucesso (criado, atualizado, excluído)
        <?php if(isset($_GET['msg'])): ?>
            <?php
                $msg = $_GET['msg'];
                $titulo = '';
                $texto = '';

                switch($msg) {
                    case 'criado':
                        $titulo = 'Produto criado!';
                        $texto = 'O produto foi adicionado com sucesso.';
                        break;
                    case 'atualizado':
                        $titulo = 'Produto atualizado!';
                        $texto = 'As informações foram salvas com sucesso.';
                        break;
                    case 'excluido':
                        $titulo = 'Produto excluído!';
                        $texto = 'O produto foi removido do sistema.';
                        break;
                }
            ?>
            Swal.fire({
                icon: 'success',
                title: '<?php echo $titulo; ?>',
                text: '<?php echo $texto; ?>',
                background: '#f5f7fa',
                color: '#1a1a1a',
                iconColor: '#0fff03ff',
                confirmButtonColor: '#3085d6'
            });
        <?php endif; ?>
    </script>
</body>
</html>