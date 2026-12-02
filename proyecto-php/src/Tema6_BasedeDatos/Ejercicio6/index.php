<?php
try {
    $conexion = new mysqli("mysql_db", "root", "root", "escuela");
    $conexion->set_charset("utf8");
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

$resultado = $conexion->query("SELECT * FROM horario");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Horario</title>
</head>

<body>

    <h1>Mi horario de clase</h1>

    <table border="1">

        <tr>
            <th>Hora</th>
            <th>Lunes</th>
            <th>Martes</th>
            <th>Miércoles</th>
            <th>Jueves</th>
            <th>Viernes</th>
        </tr>

        <?php

        $horas = ['primera', 'segunda', 'tercera', 'cuarta', 'quinta', 'sexta'];

        foreach ($horas as $hora) {
            echo "<tr>";
            echo "<th>$hora</th>";
            $resultado->data_seek(0);
            while ($fila = $resultado->fetch_assoc()) {
                echo "<td>";
                echo "<form action='modificar.php' method='GET'>";
                echo "<input type='hidden' name='dia' value='" . htmlspecialchars($fila['dia']) . "'>";
                echo "<input type='hidden' name='hora' value='$hora'>";
                echo "<button type='submit'>" . htmlspecialchars($fila[$hora]) . "</button>";
                echo "</form>";
                echo "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>

</body>

</html>