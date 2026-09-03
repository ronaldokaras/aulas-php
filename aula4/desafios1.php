<?php
$Filmes =["Matrix","Ratatui", "Até o Ultimo Homem","Relampago Maquin", "Vingadores Ultimato"];

echo "Meu primeiro filme é: " . $Filmes[0] .'<br>';
echo "Meu terceiro filme é: " . $Filmes[3] .'<br>';

$Filmes[] ="WW2" ; // Adiociona um novo filme no array
//print_r($Filmes). "<br>"; // print_r mostra o codigo no html

 
for ($i = 0; $i < count($Filmes); $i++) {
    echo $Filmes[$i] . "<br>";
} 


foreach ($Filmes as $Filme) {
    echo $Filme ."<br>";
}
?>

<?php

$nomes = ["Ana", "Bruno", "Carla"];

foreach ($nomes as $nome) {
    echo "olá, $nome!<br>";
}
?>

<?php
$notas = [8, 5, 9, 6, 4, 7, 8, 9, 1, 2, 3 ];

foreach ($notas as $nota) {
    if ($nota >= 7) {
        echo "Aprovado: $nota<br>";
    } else {
        echo "Recuperação: $nota<br>";
    }
}
?>
