<?php

class Contato {

    private $nome;
    private $telefone;

    public function __construct($nome, $telefone) {
        $this->nome = $nome;
        $this->telefone = $telefone;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getTelefone() {
        return $this->telefone;
    }
}

class Agenda {

    private $contatos;

    public function __construct() {
        $this->contatos = [];
    }

    public function adicionarContato($nome, $telefone) {
        $contato = new Contato($nome, $telefone);
        $this->contatos[] = $contato;
    }

    // LISTAR CONTATOS
    public function listar() {
        foreach ($this->contatos as $contato) {
            echo "Nome: " . $contato->getNome() .
                 " | Telefone: " . $contato->getTelefone() . "<br>";
        }
    }
}

$agenda = new Agenda();

$agenda->adicionarContato("João", "99999-1111");
$agenda->adicionarContato("Maria", "98888-2222");
$agenda->adicionarContato("Carlos", "97777-3333");

echo "=== AGENDA DE CONTATOS ===<br>";
$agenda->listar();

?>