<?php
$conexion = new mysqli("localhost", "root", "", "inventario");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta de todos los registros
$resultado = $conexion->query("SELECT * FROM insumos");

// Obtener columnas automáticamente
$columnas = [];
if ($resultado->num_rows > 0) {
    $columnas = array_keys($resultado->fetch_assoc());
    $resultado->data_seek(0); // reiniciar puntero
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario de Medicamentos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="Images/icono.png">
  <style>
    body { background-image: url('Images/pas.jpg'); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; min-height: 100vh; padding: 20px; background-size: cover;}
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    label {display: block; margin-bottom: 20px; font-weight: 600; color: #555;}
    option { padding: 10px; border-radius: 8px; border: 2px solid #ddd; font-size: 16px; }
    .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);}
    .logo-container {text-align: center; margin-bottom: 20px;}
    .logo { width: 110px; display: block; margin: 0 auto 18px auto; border-radius: 50%; box-shadow: 0 2px 8px #b2bec3; border: 3px solid #2a5d84; background: #fff; }
    input[type="text"], select {width: 100%; padding: 12px; margin-top: 8px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; transition: border-color 0.3s;}
    input[type="text"]:focus, select:focus { outline: none; border-color: #667eea;}
    .actions { display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;}
    button { padding: 12px 24px; background: #095cb9; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: all 0.3s;}
    button:hover { background: #5568d3; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);}
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background-color: #3498db; color: white; }
    a { margin-right: 15px; }
    h1 { text-align: center; }
    .salirse { margin-top: 25px; }
  </style>

  <!-- Librerías externas -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="container">
    <div class="logo-container">
      <img src="Images/icono.png" alt="Logo" class="logo" style="max-width:150px; margin-bottom:10px;">
    </div>
    <h1>REPORTE DE MEDICAMENTOS</h1>
        
    <label>
      Responsable del reporte:
      <input type="text" id="responsable" placeholder="Ingresa el nombre">
    </label>
    <label>
      Presentación:

        <option id="presentacion" name="presentacion" >Insumos</option>

    </label>

    <div class="actions">
      <button onclick="generarReporte()">Generar Reporte</button>
      <button onclick="generatePDF()">Generar PDF</button>
    </div>
       
    <!-- Aquí ya se imprime la tabla directamente -->
    <div id="reporte" style="display: none;">
      <table>
        <thead>
          <tr>
            <?php foreach ($columnas as $columna): ?>
              <th><?php echo htmlspecialchars($columna); ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
              <?php foreach ($columnas as $columna): ?>
                <td><?php echo htmlspecialchars($fila[$columna]); ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="salirse">
      <button class="btnregresar" onclick="window.location.href='info6.html'">Regresar</button>
    </div>
  </div>

  <!-- Tus scripts personalizados -->
  <script src="js/log.js/reporte6.js"></script>
  <script src="js/log.js/pdf_insumos.js"></script>

</html>
