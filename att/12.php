<?php

class Funcionario {

    private $nome;
    private $cargo;
    private $salario;

    public function __construct($nome, $cargo, $salario) {
        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getCargo() {
        return $this->cargo;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function aumentarSalario($percentual) {
        if ($percentual > 0) {
            $this->salario += $this->salario * ($percentual / 100);
        } else {
            echo "Percentual inválido!<br>";
        }
    }

    public function exibir() {
        echo "Nome: " . $this->nome . " | Cargo: " . $this->cargo . " | Salário: R$ " . number_format($this->salario, 2, ',', '.') . "<br>";
    }
}

$func = new Funcionario("Maria", "Desenvolvedora", 3000);

echo "Antes do aumento:<br>";
$func->exibir();

$func->aumentarSalario(15);

echo "Depois do aumento:<br>";
$func->exibir();

?>