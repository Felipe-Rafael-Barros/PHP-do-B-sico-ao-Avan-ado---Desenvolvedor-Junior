<?php
//Função
function saudacao($nome) {
    return "Olá, " . $nome . "!";
}

saudacao("Felipe");

//Class ou objeto
// Métodos são funções dentro de classes

class Pessoa {
    private $nome;
    protected $cpf;
    public $endereco;

    function __construct($nome, $cpf, $endereco) { //sistema que será usado para inicializar o objeto
        $this->cpf = $cpf;
        $this->endereco = $endereco;
        $this->nome = $nome;
    }

    function setNome($nome) {
        $this->nome = $nome;
    }

    function getNome() {
        return $this->nome;
    }
    function setCpf($cpf) {
        $this->cpf = $cpf;
    }
    function getCpf() {
        return $this->cpf;
    }
}

class cliente extends Pessoa{

}
echo"Iniciando o programa...\n";
$Pessoa1 = new Pessoa("Felipe", "123.456.789-00", "Rua A, 123"); // Instanciando a classe
echo"Configurações iniciais da classe";
echo "\nNome: " . $Pessoa1->getNome(); 
echo "\nEndereço: " . $Pessoa1->endereco;
echo "\ncpf: " . $Pessoa1->getCpf();
echo "\n------------------------\n";

//Em atributo públicos, a mudança pode ser de fora da classe, como abaixo:
$Pessoa1->endereco = "Rua B, 456"; // Acessando atributo público
echo $Pessoa1->endereco;

//Em atributos privados e protegidos, a mudança só pode ser feita por métodos da própria classe, como abaixo:
$Pessoa1->setNome("\nJoão"); // Acessando atributo privado via método
$Pessoa1->setCpf("\n110.035.256-32"); // Acessando atributo privado via método

//Ainda se deseja acessar o atributo privado, pode ser feito via método get:
echo "\nNome: " . $Pessoa1->getNome();  // Acessando atributo privado via método
echo "\ncpf: " . $Pessoa1->getCpf(); // Acessando atributo protected via método

echo "\n------------------------\n";

//Mostrando o protected como server:

class servidor extends Pessoa{
    public $ip;

    function __construct($nome, $cpf, $endereco, $ip) {
        parent::__construct($nome, $cpf, $endereco); // Chama o construtor da classe pai
        $this->ip = $ip;
    }

    function getCpfServidor() {
        return $this->cpf; // Acessando atributo protected da classe pai
    }
}