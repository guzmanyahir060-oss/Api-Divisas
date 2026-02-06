<?php
$url = "https://open.er-api.com/v6/latest/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$valor = $data['rates']['MXN'] ?? 0;

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cantidadUSD = floatval($_POST['cantidad']);
    $cantidadMXN = $cantidadUSD * $valor;

    $resultado = "<div class='resultado'>
        <h2>Resultado de la conversión</h2>
        <p>$" . number_format($cantidadUSD, 2) . " USD = 
        <strong>$" . number_format($cantidadMXN, 2) . " MXN</strong></p>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor USD a MXN</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        h1 {
            color: #2a5298;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 16px;
        }

        input[type="submit"] {
            background: #2a5298;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #1e3c72;
        }

        .resultado {
            margin-top: 20px;
            background: #eaf1ff;
            padding: 15px;
            border-radius: 10px;
            color: #1e3c72;
        }

        button {
            margin-top: 15px;
            background: #999;
            color: white;
            border: none;
            padding: 8px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #666;
        }
    </style>
</head>

<body>

<div class="card">
    <h1>Divisas</h1>

    <form method="post">
        <label for="cantidad">Cantidad en USD</label>
        <input type="number" id="cantidad" name="cantidad" step="0.01" required>

        <input type="submit" value="Convertir a MXN">
    </form>

    <?php echo $resultado; ?>

    <button onclick="location.href='index.php'">Regresar al inicio</button>
</div>

</body>
</html>
