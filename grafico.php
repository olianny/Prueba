<?php
include("config.php");

$sql = "SELECT * FROM resultados ORDER BY id DESC LIMIT 1";
$resultado = $conexion->query($sql);

if ($resultado === false) {
    die("Error en la consulta: " . $conexion->error);
}

$datos = $resultado->fetch_assoc();

if ($datos === null) {
    die("No hay datos disponibles");
}

$a = (int)$datos['opcion_a'];
$b = (int)$datos['opcion_b'];
$c = (int)$datos['opcion_c'];
$d = (int)$datos['opcion_d'];

$total = $a + $b + $c + $d;

if ($total == 0) {
    die("No hay votos registrados");
}

$pa = ($a / $total) * 100;
$pb = ($b / $total) * 100;
$pc = ($c / $total) * 100;
$pd = ($d / $total) * 100;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de la Encuesta</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
        }
        
        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .info {
            text-align: center;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
            color: #666;
            font-size: 16px;
            font-weight: 500;
        }
        
        .resultado {
            margin-bottom: 25px;
        }
        
        .etiqueta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .barra-contenedor {
            background-color: #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            height: 35px;
        }
        
        .barra {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            min-width: 40px;
            transition: width 0.5s ease;
        }
        
        .barra:hover {
            filter: brightness(1.1);
        }
        
        .opciones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .opcion-votos {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }
        
        .opcion-votos strong {
            color: #667eea;
            display: block;
            margin-bottom: 5px;
        }
        
        .enlaces {
            text-align: center;
            margin-top: 30px;
        }
        
        a {
            display: inline-block;
            margin: 0 10px;
            padding: 12px 25px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
            font-weight: 600;
        }
        
        a:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Resultados de la Encuesta</h2>
        
        <div class="info">
            <strong>Total de votos: <?php echo $total; ?></strong>
        </div>
        
        <div class="resultado">
            <div class="etiqueta">
                <span>Romeo Santo</span>
                <span><?php echo $a; ?> votos</span>
            </div>
            <div class="barra-contenedor">
                <div class="barra" style="width: <?php echo $pa; ?>%">
                    <?php echo round($pa, 1); ?>%
                </div>
            </div>
        </div>
        
        <div class="resultado">
            <div class="etiqueta">
                <span>Yiyo Saranta</span>
                <span><?php echo $b; ?> votos</span>
            </div>
            <div class="barra-contenedor">
                <div class="barra" style="width: <?php echo $pb; ?>%">
                    <?php echo round($pb, 1); ?>%
                </div>
            </div>
        </div>
        
        <div class="resultado">
            <div class="etiqueta">
                <span>Prince Royce</span>
                <span><?php echo $c; ?> votos</span>
            </div>
            <div class="barra-contenedor">
                <div class="barra" style="width: <?php echo $pc; ?>%">
                    <?php echo round($pc, 1); ?>%
                </div>
            </div>
        </div>
        
        <div class="resultado">
            <div class="etiqueta">
                <span>Luis Fonsi</span>
                <span><?php echo $d; ?> votos</span>
            </div>
            <div class="barra-contenedor">
                <div class="barra" style="width: <?php echo $pd; ?>%">
                    <?php echo round($pd, 1); ?>%
                </div>
            </div>
        </div>
        
        <div class="opciones">
            <div class="opcion-votos">
                <strong>Romeo Santo</strong>
                <?php echo $a; ?> votos
            </div>
            <div class="opcion-votos">
                <strong>Yiyo Saranta</strong>
                <?php echo $b; ?> votos
            </div>
            <div class="opcion-votos">
                <strong>Prince Royce</strong>
                <?php echo $c; ?> votos
            </div>
            <div class="opcion-votos">
                <strong>Luis Fonsi</strong>
                <?php echo $d; ?> votos
            </div>
        </div>
        
        <div class="enlaces">
            <a href="index.php">← Volver a Votar</a>
        </div>
    </div>
</body>
</html>