<?php
session_start();

$tema = $_SESSION['tema'] ?? 'claro';

if ($tema == 'escuro') {
    echo "<body style='background-color: #222; color: #eee; font-family: Arial'>";
} else {
    echo "<body style='background-color: #fff; color: #000; font-family: Arial'>";
}

if (!isset($_SESSION['usuario'])) {
    echo "Acesso negado. <a href='index.php'>Faça login</a>";
    exit;
}

$produtos = [
    "Camisa",
    "Calça",
    "Sapato",
    "Boné",
    "Meia",
    "Relógio",
    "Mochila",
    "Jaqueta",
    "Tênis",
    "Cinto"
];

$filtro = $_GET['busca'] ?? '';

echo "<h2>Olá, " . $_SESSION['usuario'] . "!</h2>";

echo "<form method='GET'>
Buscar produto: <input type='text' name='busca' value='$filtro'>
<input type='submit' value='Pesquisar'>
</form>";

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Produto</th></tr>";

foreach ($produtos as $p) {
    if ($filtro == '' || str_contains(strtolower($p), strtolower($filtro))) {
        echo "<tr><td>$p</td></tr>";
    }
}

echo "</table>";

echo "<br><a href='index.php'>Sair</a>";

echo "</body>";
?>
