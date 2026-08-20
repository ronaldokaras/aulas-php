<form method="post">
    <h4>Qual seu nome?</h4>
    <input type="text" name="nome">
    <h4>Qual seu salário?</h4>
    <input type="number" name="salario" step="0.01">
    <button type="submit">Enviar</button>
<br>
</form>

<?php
    $nome = $_POST['nome'];
    $salario = $_POST['salario'];

    if ($salario <= 2500) {
        echo "Olá, $nome! \n<br>";
        echo "Seu salário é: R$ $salario \n<br>";
        echo "Você está na faixa de baixa renda!\n<br>";
    } else if ($salario >= 3500 && $salario < 5000) {
        echo "Olá, $nome! \n<br>";
        echo "Seu salário é: R$ $salario \n<br>";
        echo "Você está na faixa de média renda!\n<br>";
    } else if ($salario >= 5000) {
        echo "Olá, $nome! \n<br>";
        echo "Seu salário é: R$ $salario \n<br>";
        echo "Você está na faixa de alta renda!\n<br>";
    }
?>