<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura de datos
    $cedula = $_POST["cedula"];
    $nombre = $_POST["nombre"];
    $fecha = $_POST["fecha"];

    // Productos y cantidades seleccionadas
    $productos = [
        $_POST["producto1"] => $_POST["cantidad1"],
        $_POST["producto2"] => $_POST["cantidad2"],
        $_POST["producto3"] => $_POST["cantidad3"]
    ];

    // Cálculo del total
    $total = 0;
    foreach ($productos as $producto => $cantidad) {
        $total += $producto * $cantidad;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Procesada</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #333;
            color: white;
            padding: 10px 0;
            text-align: center;
        }

        .container {
            padding: 20px;
            margin-top: 60px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #333;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>Tienda de Productos</h1>
    </header>

    <div class="container">
        <h2>Resumen de la Compra</h2>
        <p><strong>Cédula:</strong> <?php echo $cedula; ?></p>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Fecha de compra:</strong> <?php echo $fecha; ?></p>

        <table>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
            </tr>
            <?php
            foreach ($productos as $producto => $cantidad) {
                echo "<tr><td>" . $producto . "</td><td>" . $cantidad . "</td><td>$" . number_format($producto, 2) . "</td></tr>";
            }
            ?>
        </table>

        <p><strong>Total de la compra: $<?php echo number_format($total, 2); ?></strong></p>
    </div>

    <footer>
        <p>Desarrollado por: Ronny Bastidas</p>
        <p>Contacto: rabastidas@espe.com</p>
        <p>Telefono: 0962149622</p>
    </footer>
</body>
</html>
