<form method="post">
    <input type="number" name="idade">
    <button type="submit">Enviar</button>
</form>

<?php
$idade = $_POST['idade'] ?? null;
$ano = 2026 - $idade;
echo "Ano que voce nasceu é  " . $ano;
?>