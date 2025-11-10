<?php
require_once 'controllers/ProdutoController.php';

$controller = new ProdutoController();
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Criar produtos iniciais caso o banco esteja vazio
$produtosExistentes = $controller->listar();
if (empty($produtosExistentes)) {
    $produtosIniciais = [
        ['nome' => 'G3X', 'preco' => 129.90, 'categoria' => 'Futebol'],
        ['nome' => 'Furia', 'preco' => 149.90, 'categoria' => 'Futsal'],
        ['nome' => 'Funkbol', 'preco' => 99.90, 'categoria' => 'Kings League'],
    ];
    foreach ($produtosIniciais as $p) {
        $controller->criar($p);
    }
}

// Processar ações POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($acao === 'criar') {
        if($controller->criar($_POST)) {
            header('Location: index.php?acao=listar&msg=criado');
            exit;
        }
    } elseif ($acao === 'atualizar') {
        if($controller->atualizar($id, $_POST)) {
            header('Location: index.php?acao=listar&msg=atualizado');
            exit;
        }
    }
}

// Excluir produto
if ($acao === 'excluir' && $id) {
    if($controller->excluir($id)) {
        header('Location: index.php?acao=listar&msg=excluido');
        exit;
    }
}

// Exibir páginas
switch($acao) {
    case 'adicionar':
        include 'views/adicionar.php';
        break;
    case 'editar':
        $produto = $controller->buscar($id);
        include 'views/editar.php';
        break;
    case 'listar':
    default:
        $produtos = $controller->listar();
        include 'views/listar.php';
        break;
}
?>


