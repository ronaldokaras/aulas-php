<?php

function mensagem() {
    echo "Aula PHP";
}

for ($i = 1; $i <= 10; $i++) {
    mensagem (); echo " <br> ";
}


function saudacao(string $nome) {
    echo "Olá, $nome! Bem-vindo à aula de PHP.";
}

for ($i = 0; $i <= 10; $i++) {
    saudacao("Aluno $i"); echo " <br> ";
}

function nome_idade(string $nome , int $idade) {
    echo "Olá, $nome! Você tem $idade anos.";
}

nome_idade("ronaldo", 24); echo " <br> ";