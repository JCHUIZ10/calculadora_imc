
<?php

$resultado = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $peso = filter_input(INPUT_POST, "peso", FILTER_VALIDATE_FLOAT);
    $altura = filter_input(INPUT_POST, "altura", FILTER_VALIDATE_FLOAT);

    if ($peso === false || $peso === null ||
        $altura === false || $altura === null ||
        $peso <= 0 || $altura <= 0) {

        $error = "Introduce valores válidos.";

    } else {

        $resultado = $peso / ($altura * $altura);
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora IMC</title>
</head>

<body>

    <h1>Calculadora de IMC</h1>

    <form method="POST" action="">

        <label>Peso (kg):</label>
        <input type="number" name="peso"
               step="any" min="0.01" required>

        <br><br>

        <label>Altura (m):</label>
        <input type="number" name="altura"
               step="any" min="0.01" required>

        <br><br>

        <button type="submit">Calcular IMC</button>

    </form>

    <?php if ($error !== null): ?>

        <p><?= htmlspecialchars($error) ?></p>

    <?php elseif ($resultado !== null): ?>

        <h2>Resultado:</h2>

        <p>
            Tu IMC es:
            <?= number_format($resultado, 2) ?>
        </p>

    <?php endif; ?>

</body>
</html>
