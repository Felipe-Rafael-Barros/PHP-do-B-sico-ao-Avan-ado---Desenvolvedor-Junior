<?php

//Tipos de variaveis em PHP
$nome = "João"; //String
$idade = 25; //Inteiro
$altura = 1.75; //Float
$casado = false; //Boolean
$filhos = null; //Nulo
$carros = array("Fusca", "Gol", "Civic"); //Array
$pessoa = new stdClass(); //Objeto


//Exibindo os tipos de variaveis
echo "Nome: " . $nome . " (Tipo: " . gettype($nome) . ")\n";