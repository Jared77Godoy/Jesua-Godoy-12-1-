<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Principal PHP - TRANSACCIONES</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        header {
            background-color: #0069d9;
            color: white;
            padding: 1.5rem 0;
        }

        main {
            margin: 2rem;
        }

        footer {
            background-color: #333;
            color: #ccc;
            padding: 1rem 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .info-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: inline-block;
        }
    </style>
</head>
<body>

    <header>
        <h1>Bienvenido al Proyecto TRANSACCIONES</h1>
    </header>

    <main>
        <p>Esta página está generada con PHP y HTML.</p>

        <div class="info-box">
            <?php
                // Establecer zona horaria (puedes cambiarla según tu país)
                date_default_timezone_set("America/Tegucigalpa");

                // Mostrar fecha y hora actual
                echo "<strong>Fecha y hora actual:</strong><br>";
                echo date("d/m/Y H:i:s");
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 - Proyecto TRANSACCIONES</p>
    </footer>

</body>
</html>
