<?php

class Estoque {

    private $produtos;

    public function __construct() {
        $this->produtos = [];
    }

    public function adicionarProduto($nome, $quantidade) {
        if ($quantidade > 0) {
            $this->produtos[] = [
                "nome" => $nome,
                "quantidade" => $quantidade
            ];
        } else {
            echo "Quantidade inválida para $nome<br>";
        }
    }

    public function listarProdutos() {
        foreach ($this->produtos as $produto) {
            echo "Produto: " . $produto["nome"] . 
                 " | Quantidade: " . $produto["quantidade"] . "<br>";
        }
    }

    public function totalItens() {
        $total = 0;

        foreach ($this->produtos as $produto) {
            $total += $produto["quantidade"];
        }

        return $total;
    }
}

$estoque = new Estoque();

$estoque->adicionarProduto("Teclado", 10);
$estoque->adicionarProduto("Mouse", 5);
$estoque->adicionarProduto("Monitor", 3);

echo "=== ESTOQUE ===<br>";
$estoque->listarProdutos();

echo "<br>Total de itens: " . $estoque->totalItens();

?>