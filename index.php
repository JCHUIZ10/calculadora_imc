<?php
session_start();

if (!isset($_SESSION["historial"])) {
    $_SESSION["historial"] = [];
}

$expresion = trim($_POST["expresion"] ?? "");
$modo = ($_POST["modo"] ?? "DEG") === "RAD" ? "RAD" : "DEG";
$resultado = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["limpiar_historial"])) {
        $_SESSION["historial"] = [];
        $expresion = "";
    } elseif ($expresion !== "") {
        [$resultado, $error] = calcularExpresion($expresion, $modo);

        if ($error === "") {
            array_unshift($_SESSION["historial"], [
                "expresion" => $expresion,
                "modo" => $modo,
                "resultado" => $resultado
            ]);
            $_SESSION["historial"] = array_slice($_SESSION["historial"], 0, 15);
        }
    } else {
        $error = "Escribe una operación para calcular.";
    }
}

function calcularExpresion(string $expr, string $modo): array
{
    $code = strtolower($expr);

    // Reemplazos básicos y constantes
    $code = str_replace(
        ["×", "÷", "π", "^", "%"],
        ["*", "/", "M_PI", "**", "/100"],
        $code
    );

    // Evitar que la palabra "e" de funciones o palabras rompa la constante Euler
    $code = preg_replace('/(?<![a-z0-9_])e(?![a-z0-9_])/', "M_E", $code);

    // Funciones matemáticas
    $code = preg_replace('/\bsqrt\(/', "sqrt(", $code);
    $code = preg_replace('/\blog\(/', "log10(", $code);
    $code = preg_replace('/\bln\(/', "log(", $code);

    if ($modo === "DEG") {
        $code = preg_replace('/\bsin\(/', "sin(deg2rad(", $code);
        $code = preg_replace('/\bcos\(/', "cos(deg2rad(", $code);
        $code = preg_replace('/\btan\(/', "tan(deg2rad(", $code);

        // Cerrar el deg2rad() añadido a sin, cos o tan
        $code = preg_replace_callback(
            '/\b(sin|cos|tan)\(deg2rad\(([^()]+)\)/',
            function ($m) {
                return $m[1] . "(deg2rad(" . $m[2] . "))";
            },
            $code
        );
    }

    // Lista blanca de identificadores permitidos
    $limpio = preg_replace('/\b(m_pi|m_e|sqrt|log10|log|sin|cos|tan|deg2rad)\b/', "", $code);
    if (preg_match('/[^0-9+\-*\/().\s]/', $limpio)) {
        return ["", "La expresión contiene caracteres no permitidos."];
    }

    // Balanceo básico de paréntesis
    $abiertos = substr_count($code, "(");
    $cerrados = substr_count($code, ")");
    if ($abiertos > $cerrados) {
        $code .= str_repeat(")", $abiertos - $cerrados);
    } elseif ($cerrados > $abiertos) {
        return ["", "Hay paréntesis de cierre de más."];
    }

    set_error_handler(function () {
        throw new DivisionByZeroError("Operación matemática inválida.");
    });

    try {
        $valor = eval("return (" . $code . ");");
        restore_error_handler();

        if (!is_numeric($valor) || is_nan((float) $valor) || is_infinite((float) $valor)) {
            return ["", "El resultado no es un número válido o hubo división por cero."];
        }

        $redondeado = round((float) $valor, 10);
        return [(string) $redondeado, ""];
    } catch (Throwable $e) {
        restore_error_handler();
        return ["", "No se pudo evaluar la operación. Revisa la sintaxis."];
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
    <h1>Calculadora en PHP</h1>

    <form method="POST" action="">
        <p>
            <label for="expresion">Operación:</label><br>
            <input type="text" id="expresion" name="expresion" size="40"
                   placeholder="Ej: 2 + 3 * 4, sin(30), sqrt(16), 2^3"
                   value="<?= htmlspecialchars($expresion) ?>">
        </p>

        <p>
            <label for="modo">Ángulos:</label>
            <select id="modo" name="modo">
                <option value="DEG" <?= $modo === "DEG" ? "selected" : "" ?>>Grados (DEG)</option>
                <option value="RAD" <?= $modo === "RAD" ? "selected" : "" ?>>Radianes (RAD)</option>
            </select>

            <button type="submit">Calcular</button>
            <button type="button" onclick="limpiarCampo()">Limpiar</button>
        </p>
    </form>

    <p><strong>Ayuda rápida:</strong> +, -, *, /, ^, %, sqrt(), log(), ln(), sin(), cos(), tan(), pi, e</p>

    <?php if ($error !== ""): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($error) ?></p>
    <?php elseif ($resultado !== ""): ?>
        <p><strong>Resultado:</strong> <?= htmlspecialchars($resultado) ?></p>
    <?php endif; ?>

    <hr>

    <h2>Historial</h2>
    <?php if (empty($_SESSION["historial"])): ?>
        <p>No hay cálculos guardados.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION["historial"] as $item): ?>
                <li>
                    <a href="#" onclick="usarExpresion('<?= htmlspecialchars(addslashes($item['expresion'])) ?>'); return false;">
                        <?= htmlspecialchars($item["expresion"]) ?>
                    </a>
                    (<?= htmlspecialchars($item["modo"]) ?>) = <strong><?= htmlspecialchars($item["resultado"]) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>

        <form method="POST" action="">
            <button type="submit" name="limpiar_historial" value="1">Borrar historial</button>
        </form>
    <?php endif; ?>

    <script>
        function limpiarCampo() {
            document.getElementById("expresion").value = "";
            document.getElementById("expresion").focus();
        }

        function usarExpresion(exp) {
            document.getElementById("expresion").value = exp;
            document.getElementById("expresion").focus();
        }
    </script>
</body>
</html>