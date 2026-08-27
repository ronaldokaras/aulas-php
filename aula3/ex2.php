<h1> Mostrar de 10 até 20 </h1>
<!-- Mostrar de 10 até 20 -->
<?php
for ($i = 10; $i < 21; $i++) {
    echo $i . "  <br>";
}
?>
<br>

<h1> Mostrar de 10 até 1 </h1>
<!-- Mostrar de 10 até 1 -->
<?php
for ($i = 10; $i >= 1; $i--) {
    echo $i . "  <br>";
}
?>
<br>

<h1> Mostrar apenas PARESS </h1>
<!-- Mostrar apenas PARES  -->
<?php
for ($i = 0; $i <= 20; $i++) {
    if ($i % 2 == 0){
    echo $i . "  <br>";}
}
?>
<br>

<h1> Mostrar apenas IMPARES </h1>
<!-- Mostrar apenas IMPARES -->
<?php
for ($i = 0; $i <= 20; $i++) {
    if ($i % 2 == 1){
    echo $i . "  <br>";}
}
?>
<br>

<h1> numeros </h1>

<?php

$i = 1;

while ($i <= 5) {
    echo $i . "  <br>";
    $i++;
}
?>
<br>

<h1> Mostrar Alunos </h1>

<?php

for ($aluno = 1; $aluno <= 5; $aluno++){
    echo "Analisando aluno " . $aluno . "<br>";
}
?>

<!-- Mostrar notas dos alunos -->

<?php
for ($aluno = 1; $aluno <= 5; $aluno++){
    $nota = $aluno + 5;
    if ($nota >= 7){
        echo "Aluno " . $aluno . " : Aprovado<br>";
    } else { 
        echo "Aluno " . $aluno . " : Reprovado<br>";
    }
}
?>

<h1> Senha de 1 até 20 </h1>
<!-- Mostrar senhas de 1 até 20 e usa formatação de 3 dígitos, sprintf -->
<?php
for ($i = 1; $i <= 20; $i++) {
    echo sprintf("%03d", $i) . "  <br>";
}
?>

<h1> Senha de 1 até 50 </h1>
<!-- Mostrar senhas de 1 até 50 colocando sempre a 5 senha como prioritária -->
<?php
for ($i = 1; $i <= 50; $i++) {
    $numeros = sprintf("%03d", $i);
    if ($i % 10 == 0) {
        echo $numeros . " -  SUPER NÚMERO SENHA PRIORITARIA <br>";
    } else if ($i % 5 == 0) {
        echo $numeros . " -  SENHA PRIORITARIA <br>";
    } 
    else {
        echo $numeros . " <br>";
    }
}
?>