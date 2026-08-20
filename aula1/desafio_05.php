<form method="post">
    <h4>Qual seu nome?</h4>
    <input type="text" name="nome">
    <h4>Qual sua idade?</h4>
    <input type="number" name="idade"> 
<br>
    <h4>Qual sua cidade?</h4>
    <input type ="cidade" name="cidade">
    <button type="submit">Enviar</button>
<br>

<?php
$nome = $_POST['nome'] ?? null;
echo "Olá, " . $nome . "! ";
$idade = $_POST['idade'] ?? null;

if ($idade >= 18) {
    echo " Você é maior de idade. Sua idade é: ". $idade;
} else {
    echo " Você é menor de idade. Sua idade é: ". $idade;
}

$cidade = $_POST['cidade'] ?? null;
if ($cidade) {
    echo ". Você mora em " . $cidade;
}
?>

