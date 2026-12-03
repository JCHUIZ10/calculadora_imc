<?php
$resultado = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = filter_input(INPUT_POST, "num1", FILTER_VALIDATE_FLOAT);
    $num2 = filter_input(INPUT_POST, "num2", FILTER_VALIDATE_FLOAT);
    $operacion = $_POST["operacion"] ?? "";

    if ($num1 === false || $num2 === false) {
        $error = "Ingresa dos números válidos.";
    } else {
        switch ($operacion) {
            case "sumar":
                $resultado = $num1 + $num2;
                break;
            case "restar":
                $resultado = $num1 - $num2;
                break;
            case "multiplicar":
                $resultado = $num1 * $num2;
                break;
            case "dividir":
                if ($num2 == 0) {
                    $error = "No se puede dividir entre cero.";
                } else {
                    $resultado = $num1 / $num2;
                }
                break;
            default:
                $error = "Operación no válida.";
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora en PHP</title>
</head>
<body>
    <h1>Calculadora básica en PHP</h1>

    <form method="POST" action="">
        <input type="number" step="any" name="num1" placeholder="Número 1" required
               value="<?= isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : '' ?>">

        <select name="operacion" required>
            <option value="sumar" <?= (($_POST['operacion'] ?? '') === 'sumar') ? 'selected' : '' ?>>+</option>
            <option value="restar" <?= (($_POST['operacion'] ?? '') === 'restar') ? 'selected' : '' ?>>-</option>
            <option value="multiplicar" <?= (($_POST['operacion'] ?? '') === 'multiplicar') ? 'selected' : '' ?>>*</option>
            <option value="dividir" <?= (($_POST['operacion'] ?? '') === 'dividir') ? 'selected' : '' ?>>/</option>
        </select>

        <input type="number" step="any" name="num2" placeholder="Número 2" required
               value="<?= isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : '' ?>">

        <button type="submit">Calcular</button>
    </form>

    <?php if ($error !== null): ?>
        <p style="color: red;"><strong>Error:</strong> <?= htmlspecialchars($error) ?></p>
    <?php elseif ($resultado !== null): ?>
        <p><strong>Resultado:</strong> <?= htmlspecialchars((string) $resultado) ?></p>
    <?php endif; ?>
</body>
</html>