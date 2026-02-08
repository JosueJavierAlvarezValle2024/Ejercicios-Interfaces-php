<?php
$imc = null;
$mensaje = "";
$clase_css = "";
$peso = "";
$altura = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = isset($_POST['peso']) ? floatval($_POST['peso']) : 0;
    $altura = isset($_POST['altura']) ? floatval($_POST['altura']) : 0;

    
    if ($peso > 0 && $altura > 0) {
        
        $altura_metros = $altura / 100;

        
        $imc = $peso / ($altura_metros * $altura_metros);
        
        
        $imc = number_format($imc, 2);

        
        if ($imc < 18.5) {
            $mensaje = "Bajo Peso";
            $clase_css = "alerta"; 
            $recomendacion = "Es recomendable consultar a un nutricionista para mejorar tu ingesta calórica.";
        } elseif ($imc >= 18.5 && $imc < 24.9) {
            $mensaje = "Peso Normal";
            $clase_css = "exito";
            $recomendacion = "¡Excelente! Mantén tu estilo de vida saludable.";
        } elseif ($imc >= 25 && $imc < 29.9) {
            $mensaje = "Sobrepeso";
            $clase_css = "advertencia";
            $recomendacion = "Considera realizar más actividad física y revisar tu dieta.";
        } else {
            $mensaje = "Obesidad";
            $clase_css = "peligro";
            $recomendacion = "Es importante acudir a un médico para evitar riesgos cardiovasculares.";
        }
    } else {
        $mensaje = "Por favor ingresa valores válidos.";
        $clase_css = "peligro";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Salud IMC</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #01f4c3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .contenedor { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; color: #666; }
        input[type="number"] { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; } /* box-sizing arregla el ancho */
        button { width: 100%; padding: 10px; background-color: #5c6bc0; color: white; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; font-size: 16px; transition: background 0.3s; }
        button:hover { background-color: #3949ab; }
        
        /* Clases dinámicas para el resultado */
        .resultado { margin-top: 20px; padding: 15px; border-radius: 5px; text-align: center; }
        .exito { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .advertencia { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .peligro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alerta { background-color: #cce5ff; color: #004085; border: 1px solid #b8daff; }
        
        .imc-numero { font-size: 2em; font-weight: bold; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>Control de Salud</h2>
    <form method="POST" action="">
        <label for="peso">Peso (Kg):</label>
        <input type="number" id="peso" name="peso" step="0.1" required value="<?php echo $peso; ?>" placeholder="Ej: 70.5">

        <label for="altura">Altura (cm):</label>
        <input type="number" id="altura" name="altura" step="1" required value="<?php echo $altura; ?>" placeholder="Ej: 175">

        <button type="submit">Calcular IMC</button>
    </form>

    <?php if ($imc): ?>
        <div class="resultado <?php echo $clase_css; ?>">
            <span>Tu IMC es:</span>
            <span class="imc-numero"><?php echo $imc; ?></span>
            <strong><?php echo $mensaje; ?></strong>
            <p style="font-size: 0.9em; margin-top: 10px;"><?php echo $recomendacion; ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>