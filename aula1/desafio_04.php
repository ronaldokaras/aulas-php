<form method="post">
    <h1>Verificar se é maior de idade</h1>
    <input type="number" name="idade">
    <button type="submit">Enviar</button>
</form>

<?php
$idade = $_POST['idade'] ?? null;

if ($idade >= 18) {
    echo "Você é maior de idade.";
} else {
    echo "Você é menor de idade.";
}
?>