<?php

$alunos = ["Ana", "Bruno", "Carla"];
$nota_alunos = [8, 5, 9];

$aprovados = 0;
$reprovados = 0;

foreach ($nota_alunos as $index => $nota) {
    $status = $nota >= 7 ? "Aprovado" : "Recuperação";
    echo "Aluno: {$alunos[$index]}<br> $status: $nota<br><br>";

    if ($nota >= 7) {
        $aprovados++;
    } else {
        $reprovados++;
    }
}

echo "Total de aprovados: $aprovados<br>";
echo "Total em recuperação: $reprovados<br>";

$maior_nota = max($nota_alunos);
echo "Maior nota da turma: $maior_nota";

?>