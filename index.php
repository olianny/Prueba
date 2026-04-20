<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta</title>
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
            max-width: 500px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
            font-size: 28px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        form {
            display: flex;
            flex-direction: column;
        }
        
        .opcion {
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .opcion:hover {
            border-color: #667eea;
            background: #f0f4ff;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
        }
        
        .opcion input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 8px;
            transition: border-color 0.3s;
        }
        
        .opcion input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }
        
        .boton-grupo {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        button[type="reset"] {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }
        
        button[type="reset"]:hover {
            background: #e0e0e0;
        }
        
        .ver-resultados {
            text-align: center;
            margin-top: 20px;
        }
        
        .ver-resultados a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .ver-resultados a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Elige tu cantante favorito</h1>
        <p class="subtitle">Ingresa tus votos para cada opción</p>
        
        <form method="POST" action="guardar.php">
            <div class="opcion">
                <label for="votos_a">Romeo Santo</label>
                <input type="number" id="votos_a" name="a" value="0" min="0" required>
            </div>
            
            <div class="opcion">
                <label for="votos_b">Yiyo Satanta</label>
                <input type="number" id="votos_b" name="b" value="0" min="0" required>
            </div>
            
            <div class="opcion">
                <label for="votos_c">Prince Royce</label>
                <input type="number" id="votos_c" name="c" value="0" min="0" required>
            </div>
            
            <div class="opcion">
                <label for="votos_d">Luis Fonsi</label>
                <input type="number" id="votos_d" name="d" value="0" min="0" required>
            </div>
            
            <div class="boton-grupo">
                <button type="submit">✓ Guardar Votos</button>
                <button type="reset">↺ Limpiar</button>
            </div>
        </form>
        
        <div class="ver-resultados">
            <a href="grafico.php">📊 Ver Resultados</a>
        </div>
    </div>
</body>
</html>