<?php

// ARRAY é tudo: Lista, dicionário, conjunto, pilha, fila, árvore.

//ARRAY INDEXADOS (Lista)

$Pessoas = array("Felipe", "Caio", "Helena", "Lídia");
echo $Pessoas[2]; // Helena

//ARRAY ASSOCIATIVOS (Dicionário/HashMap)

$Cidadao = [
    "nome" => "João",
    "idade" => 25,
    "cidade" => "São Paulo"
];
echo $Cidadao[2]; // 25
echo $Cidadao["cidade"]; // São Paulo

// ARRAY MULTIDIMENSIONAIS (dicionário complexo)
$empresa = [
    "nome" => "Tech Corp",
    "funcionarios" => [
        ["nome" => "Maria", "cargo" => "Dev"],
        ["nome" => "Pedro", "cargo" => "Designer"]
    ]
];

echo $empresa["funcionarios"][0]["nome"]; // "Maria"

//--------------------------------------------------------------

$cores = ["azul", "verde", "vermelho"];

// Informações
count($cores);        // Quantidade de elementos: 3
in_array("verde", $cores); // Verifica se existe: true
array_key_exists("nome", $pessoa); // Verifica chave

// Modificando
array_pop($cores);    // Remove último
array_shift($cores);  // Remove primeiro
unset($cores[1]);     // Remove elemento específico

// Ordenação
sort($cores);         // Ordem crescente
rsort($cores);        // Ordem decrescente
asort($pessoa);       // Ordena associativo pelos valores
ksort($pessoa);       // Ordena associativo pelas chaves

// Outras úteis
array_merge($array1, $array2); // Junta arrays
array_slice($cores, 1, 2);     // Extrai parte do array
implode(", ", $cores);         // Array para string
explode(", ", "a,b,c");        // String para array

