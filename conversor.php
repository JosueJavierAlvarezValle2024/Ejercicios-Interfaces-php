<?php
$resultado = "";
$valor = "";
$tipo_conversion = "";
$simbolo_origen = "";
$simbolo_destino = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = floatval($_POST['valor']);
    $tipo_conversion = $_POST['tipo_conversion'];

    switch ($tipo_conversion) {
    
        case 'm_km':
            $calculo = $valor / 1000;
            $simbolo_origen = "Metros";
            $simbolo_destino = "Kilómetros";
            break;
        case 'km_m':
            $calculo = $valor * 1000;
            $simbolo_origen = "Kilómetros";
            $simbolo_destino = "Metros";
            break;
        
        
        case 'c_f':
            $calculo = ($valor * 9/5) + 32;
            $simbolo_origen = "°C";
            $simbolo_destino = "°F";
            break;
        case 'f_c':
            $calculo = ($valor - 32) * 5/9;
            $simbolo_origen = "°F";
            $simbolo_destino = "°C";
            break;

        
        case 'kg_lb':
            $calculo = $valor * 2.20462;
            $simbolo_origen = "Kg";
            $simbolo_destino = "Libras";
            break;
            
        
        case 'gb_mb':
            $calculo = $valor * 1024;
            $simbolo_origen = "GB";
            $simbolo_destino = "MB";
            break;

        default:
            $resultado = "Selección no válida";
            break;
    }

    
    if (isset($calculo)) {
        $resultado = number_format($calculo, 2); 
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor Universal</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #e0f7fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #1de6e6fb; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        h1 { color: #006064; margin-bottom: 20px; font-size: 1.5rem; }
        
        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 1rem; }
        
        button { background-color: #00bcd4; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-size: 1.1rem; cursor: pointer; margin-top: 10px; transition: background 0.3s; }
        button:hover { background-color: #0097a7; }

        .resultado-box { margin-top: 25px; padding: 15px; background-color: #f1f8e9; border: 1px solid #c5e1a5; border-radius: 4px; color: #33691e; }
        .valor-final { font-size: 2rem; font-weight: bold; display: block; margin: 10px 0; }
        .detalle { font-size: 0.9rem; color: #558b2f; }
    </style>
</head>
<body>

<div class="card">
    <h1>Conversor Universal</h1>
    <form method="POST">
        <div class="form-group">
            <label>Valor a convertir:</label>
            <input type="number" name="valor" step="any" required value="<?php echo $valor; ?>" placeholder="Ingresa una cantidad">
        </div>

        <div class="form-group">
            <label>Tipo de Conversión:</label>
            <select name="tipo_conversion">
                <optgroup label="Longitud">
                    <option value="m_km" <?php if($tipo_conversion == 'm_km') echo 'selected'; ?>>Metros a Kilómetros</option>
                    <option value="km_m" <?php if($tipo_conversion == 'km_m') echo 'selected'; ?>>Kilómetros a Metros</option>
                </optgroup>
                <optgroup label="Temperatura">
                    <option value="c_f" <?php if($tipo_conversion == 'c_f') echo 'selected'; ?>>Celsius a Fahrenheit</option>
                    <option value="f_c" <?php if($tipo_conversion == 'f_c') echo 'selected'; ?>>Fahrenheit a Celsius</option>
                </optgroup>
                <optgroup label="Peso">
                    <option value="kg_lb" <?php if($tipo_conversion == 'kg_lb') echo 'selected'; ?>>Kilogramos a Libras</option>
                </optgroup>
                <optgroup label="Informática">
                    <option value="gb_mb" <?php if($tipo_conversion == 'gb_mb') echo 'selected'; ?>>Gigabytes a Megabytes</option>
                </optgroup>
            </select>
        </div>

        <button type="submit">Convertir</button>
    </form>

    <?php if ($resultado !== ""): ?>
        <div class="resultado-box">
            <span class="detalle"><?php echo $valor . " " . $simbolo_origen; ?> equivale a:</span>
            <span class="valor-final"><?php echo $resultado . " " . $simbolo_destino; ?></span>
        </div>
    <?php endif; ?>
</div>

</body>
</html>