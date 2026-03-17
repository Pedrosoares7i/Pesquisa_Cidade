<?php
include("conn.php");

$estado = $_POST["estado"];
$cidade = $_POST["cidade"];

$sql = "SELECT C.NOME AS CIDADE, E.NOME AS ESTADO
        FROM CIDADE C, ESTADO E
        WHERE C.CODIGO_ESTADO = E.CODIGO_ESTADO
        AND E.NOME LIKE '%$estado%'
        AND C.NOME LIKE '%$cidade'";

$resultado = $conn -> query ($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Pesquisa</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="caixa">
        <h2>Resultado da Pesquisa</h2>
        <a href="index.html">Nova Pesquisa</a>
    </div>

    <table>
        <tr>
            <th>Cidade</th>
            <th>Estado</th>
        </tr>
 

    <?php
    if ($resultado ->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["CIDADE"] . "</td>";
            echo "<td>" . $row["ESTADO"] . "</td>";
            echo "</tr>";
        }
    } else{
        echo "<tr><td colspan='2'>Nenhum resultado encontrado</td></tr>";
    }
    ?>
    </table>
</body>
</html>

