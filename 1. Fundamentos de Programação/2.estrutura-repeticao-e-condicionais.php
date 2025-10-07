<?php

// Estruturas condicionais em PHP
$opcao = "1";

if ($opcao == "1") {
    echo "Opção 1 selecionada.(If else)";
} elseif ($opcao == "2") {
    echo "Opção 2 selecionada.(If else)";
} else {
    echo "Opção inválida.(If else)";
}

switch ($opcao) {
    case "1":
        echo "Opção 1 selecionada.(switch)";
        break;
    case "2":
        echo "Opção 2 selecionada.(switch)";
        break;
    default:
        echo "Opção inválida.(switch)";
        break;
}

// Estruturas de repetição em PHP


for ($i= 0; $i< 3; $i++)
    {
    echo $i;
    }

$j = 0;

while ($j < 3) {
    echo "Com j:". $j; // Use "." no lugar de "+' em String+inteiro.
    $j++;
}

$Array_comida = ["Arroz", "Feijão", "Carne"];

foreach ($Array_comida as $comida) {
    echo "\nComida: " . $comida;
}