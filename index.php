<?php

session_start();

require_once __DIR__ . '/src/Prestamo.php';

$resumen = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtener y validar los datos
    $monto = filter_input(INPUT_POST, 'monto', FILTER_VALIDATE_FLOAT);

    $tasaInteres = filter_input(
        INPUT_POST,
        'tasaInteres',
        FILTER_VALIDATE_FLOAT
    );

    $plazo = filter_input(INPUT_POST, 'plazo', FILTER_VALIDATE_INT);

    // Validar los datos ingresados
    if ($monto === false || $monto === null ||
        !is_finite($monto) || $monto <= 0) {

        $error = 'Ingrese un monto válido mayor que cero.';

    } elseif ($tasaInteres === false || $tasaInteres === null ||
              !is_finite($tasaInteres) ||
              $tasaInteres < 0 || $tasaInteres > 100) {

        $error = 'La tasa de interés debe estar entre 0 y 100 %.';

    } elseif ($plazo === false || $plazo === null || $plazo <= 0) {

        $error = 'El plazo debe ser un número entero mayor que cero.';

    } else {

        $prestamo = new Prestamo($monto, $tasaInteres, $plazo);

        $resumen = $prestamo->obtenerResumen();
    }

    // Guardar temporalmente los resultados y errores
    $_SESSION['resumen'] = $resumen;
    $_SESSION['error'] = $error;

    // Redirigir para evitar el reenvío del formulario
    header('Location: index.php', true, 303);
    exit;
}

// Recuperar los resultados
$resumen = $_SESSION['resumen'] ?? null;
$error = $_SESSION['error'] ?? '';

// Eliminar los datos temporales
unset($_SESSION['resumen'], $_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Calculadora de préstamos</title>

        <link rel="stylesheet" href="diseño/estilos.css">
    </head>

    <body>

        <main class="contenedor">

            <h1>Calculadora de préstamos</h1>

            <p>Ingrese los datos para calcular su préstamo.</p>

            <form method="POST" action="index.php">

                <label for="monto">Monto del préstamo ($):</label>
                <input type="number"
                    id="monto"
                    name="monto"
                    min="0.01"
                    step="0.01"
                    required>

                <label for="tasaInteres">
                    Tasa de interés anual (%):
                </label>
                <input type="number"
                    id="tasaInteres"
                    name="tasaInteres"
                    min="0"
                    max="100"
                    step="0.01"
                    required>

                <label for="plazo">Plazo en meses:</label>
                <input type="number"
                    id="plazo"
                    name="plazo"
                    min="1"
                    step="1"
                    required>

                <button type="submit">Calcular préstamo</button>

            </form>

            <?php if ($error !== ''): ?>

                <p class="error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endif; ?>

            <?php if ($resumen !== null): ?>

                <section class="resultados">

                    <h2>Resultados del préstamo</h2>

                    <p>Monto solicitado: $
                        <?= number_format($resumen['monto'], 2) ?>
                    </p>

                    <p>Interés generado: $
                        <?= number_format($resumen['interes'], 2) ?>
                    </p>

                    <p>Total a pagar: $
                        <?= number_format($resumen['total'], 2) ?>
                    </p>

                    <p>Cuota mensual aproximada: $
                        <?= number_format($resumen['cuota'], 2) ?>
                    </p>

                </section>

            <?php endif; ?>

        </main>

    </body>

</html>