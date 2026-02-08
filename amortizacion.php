<?php
// Variables iniciales
$monto = "";
$tasa_anual = "";
$plazo = "";
$tabla_amortizacion = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST['monto']);
    $tasa_anual = floatval($_POST['tasa']);
    $plazo = intval($_POST['plazo']);

    if ($monto > 0 && $tasa_anual > 0 && $plazo > 0) {
        $saldo = $monto;
        $tasa_mensual = ($tasa_anual / 12) / 100; 

      
        $cuota = ($monto * $tasa_mensual) / (1 - pow(1 + $tasa_mensual, -$plazo));
        
        
        for ($i = 1; $i <= $plazo; $i++) {
            $interes = $saldo * $tasa_mensual;
            $abono_capital = $cuota - $interes;
            $saldo = $saldo - $abono_capital;
            
           
            if ($saldo < 0) $saldo = 0;

            
            $tabla_amortizacion[] = [
                'mes' => $i,
                'cuota' => $cuota,
                'interes' => $interes,
                'abono_capital' => $abono_capital,
                'saldo' => $saldo
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Préstamos</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #362ff5fa; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #f6b01afa; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2c3e50; }
        
        .form-row { display: flex; gap: 15px; margin-bottom: 20px; }
        .form-group { flex: 1; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; transition: background 0.3s; }
        button:hover { background-color: #219150; }

        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .resumen { background: #e8f8f5; padding: 15px; border-radius: 5px; margin-top: 20px; text-align: center; border: 1px solid #a9dfbf; }
    </style>
</head>
<body>

<div class="container">
    <h1>Simulador de Crédito</h1>
    
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Monto del Préstamo ($):</label>
                <input type="number" name="monto" required value="<?php echo $monto; ?>" placeholder="Ej: 10000">
            </div>
            <div class="form-group">
                <label>Tasa Anual (%):</label>
                <input type="number" name="tasa" step="0.1" required value="<?php echo $tasa_anual; ?>" placeholder="Ej: 15">
            </div>
            <div class="form-group">
                <label>Plazo (Meses):</label>
                <input type="number" name="plazo" required value="<?php echo $plazo; ?>" placeholder="Ej: 12">
            </div>
        </div>
        <button type="submit">Calcular Tabla</button>
    </form>

    <?php if (!empty($tabla_amortizacion)): ?>
        <div class="resumen">
            <h3>Cuota Mensual Fija: $<?php echo number_format($tabla_amortizacion[0]['cuota'], 2); ?></h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Mes</th>
                    <th>Cuota</th>
                    <th>Interés</th>
                    <th>Capital</th>
                    <th>Saldo Restante</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tabla_amortizacion as $fila): ?>
                <tr>
                    <td><?php echo $fila['mes']; ?></td>
                    <td>$<?php echo number_format($fila['cuota'], 2); ?></td>
                    <td>$<?php echo number_format($fila['interes'], 2); ?></td>
                    <td>$<?php echo number_format($fila['abono_capital'], 2); ?></td>
                    <td>$<?php echo number_format($fila['saldo'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>