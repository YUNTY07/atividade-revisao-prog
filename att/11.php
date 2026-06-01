<?php

class Retangulo {

    private $largura;
    private $altura;

    public function __construct($largura, $altura) {
        $this->setLargura($largura);
        $this->setAltura($altura);
    }

    public function getLargura() {
        return $this->largura;
    }

    public function getAltura() {
        return $this->altura;
    }

    // SETTERS com validação (positivos)
    public function setLargura($largura) {
        if ($largura > 0) {
            $this->largura = $largura;
        } else {
            echo "Largura inválida!<br>";
        }
    }

    public function setAltura($altura) {
        if ($altura > 0) {
            $this->altura = $altura;
        } else {
            echo "Altura inválida!<br>";
        }
    }

    
    public function calcularArea() {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro() {
        return 2 * ($this->largura + $this->altura);
    }
}

// TESTE
$r1 = new Retangulo(10, 5);
$r2 = new Retangulo(8, 7);

echo "Área R1: " . $r1->calcularArea() . "<br>";
echo "Área R2: " . $r2->calcularArea() . "<br>";


if ($r1->calcularArea() > $r2->calcularArea()) {
    echo "R1 tem maior área";
} elseif ($r2->calcularArea() > $r1->calcularArea()) {
    echo "R2 tem maior área";
} else {
    echo "Os dois têm a mesma área";
}

?>