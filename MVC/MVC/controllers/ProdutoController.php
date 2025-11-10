<?php
require_once 'config/database.php';
require_once 'models/Produto.php';

class ProdutoController {
    private $db;
    private $produto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->produto = new Produto($this->db);
    }

    public function listar() {
        $stmt = $this->produto->listar();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar($dados) {
        $this->produto->nome = $dados['nome'];
        $this->produto->preco = $dados['preco'];
        $this->produto->categoria = $dados['categoria'];
        
        if($this->produto->criar()) {
            return true;
        }
        return false;
    }

    public function buscar($id) {
        $this->produto->id = $id;
        if($this->produto->buscarPorId()) {
            return [
                'id' => $this->produto->id,
                'nome' => $this->produto->nome,
                'preco' => $this->produto->preco,
                'categoria' => $this->produto->categoria
            ];
        }
        return null;
    }

    public function atualizar($id, $dados) {
        $this->produto->id = $id;
        $this->produto->nome = $dados['nome'];
        $this->produto->preco = $dados['preco'];
        $this->produto->categoria = $dados['categoria'];
        
        if($this->produto->atualizar()) {
            return true;
        }
        return false;
    }

    public function excluir($id) {
        $this->produto->id = $id;
        if($this->produto->excluir()) {
            return true;
        }
        return false;
    }
}
?>