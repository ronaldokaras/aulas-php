<?php
    $nome = "Ronaldo";
    $idade = "24";
    $nota1 = 7.5;
    $nota2 = 5.5;
    $nota3 = 4.0;
    $estudosextras = True;
    $frequencia = 65;

    $mediafinal = ($nota1 + $nota2 + $nota3) / 3;


    echo "Olá, $nome! \n<br>";
    echo "Idade: $idade anos \n<br>";
    echo "Nota: " . number_format($mediafinal, 2, '.', '') . " \n<br>";

    if ($mediafinal < 5) {
        echo " Reprovado!\n<br>";

    } else if ($mediafinal >= 9) {
        echo " Excelente desempenho!\n<br>";

    } else if ($mediafinal >= 7) {
        echo " Aprovado! Bom desempenho!\n<br>";

    } else if ($mediafinal >= 5) {
        echo "Recuperação !\n<br>";
    }

    if ($mediafinal >= 7 && $frequencia < 75) {
    echo "Frequência insuficiente!<br>";
    echo "Reprovado por falta!<br>";
    } else {
        echo "Frequência suficiente!<br>";
    }

    if ($mediafinal <7 && $estudosextras == True) {
        echo "Necessário fazer estudos extras!\n<br>";
    } else {
        echo "Sem recuperação!\n<br>";
    }
?>

<?php
    // Dados do aluno
    $nome = "Ronaldo";
    $idade = "24";
    $nota1 = 7.5;
    $nota2 = 5.5;
    $nota3 = 4.0;
    $estudosextras = True;
    $frequencia = 65;

    // Cálculo da média
    $mediafinal = ($nota1 + $nota2 + $nota3) / 3;

    // Exibição das informações
    echo "Olá, $nome! \n<br>";
    echo "Idade: $idade anos \n<br>";
    echo "Nota: " . number_format($mediafinal, 2, '.', '') . " \n<br>";

    // 1. Verificação da média (conceito)
    if ($mediafinal < 5) {
        echo "Reprovado! \n<br>";
    } else if ($mediafinal >= 9) {
        echo "Excelente desempenho! \n<br>";
    } else if ($mediafinal >= 7) {
        echo "Aprovado! Bom desempenho! \n<br>";
    } else if ($mediafinal >= 5) {
        echo "Recuperação! \n<br>";
    }

    // 2. Verificação de frequência (CORRIGIDA)
    // Só reprova por falta se a média for >= 7 E a frequência for MENOR que 75%
    if ($mediafinal >= 7 && $frequencia < 75) {
        echo "Frequência insuficiente! \n<br>";
        echo "Reprovado por falta! \n<br>";
    } else {
        // Se a média for menor que 7, a falta não é o motivo principal (já está em recuperação)
        // Mas ainda assim informamos que a frequência está ok para os critérios de aprovação direta
        echo "Frequência suficiente! \n<br>";
    }

    // 3. Verificação de estudos extras (mantido, pois faz sentido)
    if ($mediafinal < 7 && $estudosextras == True) {
        echo "Necessário fazer estudos extras! \n<br>";
    } else {
        echo "Sem recuperação! \n<br>";
    }
?>