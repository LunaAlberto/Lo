<?php
// Establecer la zona horaria a Ciudad de México
date_default_timezone_set('America/Mexico_City');
?>
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido Luna</title>
    <style>
        body {
            background-color: #f0f8ff;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }
        h1 {
            color: #1e3a8a;
            font-size: 48px;
        }
        p {
            color: #2563eb;
            font-size: 24px;
        }
    </style>
</head>
<body>
<h1>Bienvenido Luna </h1>
<p>Hoy es <?php echo date("d/m/Y H:i:s"); ?></p>
</body>
</html>
