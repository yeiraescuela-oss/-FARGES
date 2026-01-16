<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario - Insumos</title>
  <link rel="icon" type="image/x-icon" href="Images/icono.png">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
  <style>
    body {background-image: url('Images/fonis.png'); margin:0; font-family:Arial; padding:40px;}
    .tit {text-align:center; font-size:40px; font-weight:bold; margin-bottom:20px;}
    #formulario {width:90%; margin:auto; background:#fff; padding:20px; border-radius:15px; display:flex; flex-wrap:wrap; gap:20px;}
    input {padding:12px; font-size:16px; border-radius:10px; border:2px solid #007bff;}
    button {padding:12px; font-size:16px; border-radius:10px; background:#0871fcff; border:none; color:#fff;}
    button:hover {transform:scale(1.07); background:#005fcc;}
    table {width:90%; margin:20px auto; border-collapse:collapse; background:#fff; border-radius:10px;}
    th, td {padding:12px; border:1px solid #ccc; text-align:center;}
    th {background:#007bff; color:#fff;}
    .fila-roja {background-color:#f8d7da;}
    .fila-amarilla {background-color:#fff3cd;}
    .fila-verde {background-color:#d4edda;}
  </style>
</head>
<body>

  <div class="tit">INVENTARIO DE INSUMOS</div>

  <form id="formulario">
    <input type="text" id="codigoBarras" name="codigo_barras" placeholder="Código" required>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
    <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" required>

    <button type="submit">Agregar</button>
    <button type="button" onclick="window.location.href='info6.html'">Regresar</button>
    <button type="button" onclick="window.location.href='grafica_insumos.php'">ver gráfica</button>
    <button type="button" onclick="mostrarAvisos()">🔔 Avisos</button>
  </form>

  <table id="tabla-inventario">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Cantidad</th>
        <th>Código Barras</th>
      </tr>
    </thead>
    <tbody id="cuerpo-tabla"></tbody>
  </table>

  <script>
  let mensajesGlobales = [];

  document.getElementById("formulario").addEventListener("submit", function(e){
    e.preventDefault();
    const datos = new FormData(this);

    fetch("guardar_insumos.php", { method: "POST", body: datos })
      .then(r => r.text())
      .then(r => {
        if (r.trim() === "OK") {
          Swal.fire("Guardado", "El insumo fue agregado correctamente", "success");
          this.reset();
          cargarTabla();
        } else {
          Swal.fire("Error", r, "error");
        }
      })
      .catch(() => Swal.fire("Error", "Fallo la petición al guardar", "error"));
  });

  function cargarTabla(){
    fetch("obtener_insumos.php")
      .then(res => res.json())
      .then(data => {
        let html = "";
        mensajesGlobales = [];

        data.forEach(row => {
          let clase = "fila-verde";

          if (row.cantidad <= 5) {
            clase = "fila-roja";
            mensajesGlobales.push(`❌ ${row.nombre} stock crítico (${row.cantidad}).`);
          } else if (row.cantidad <= 21) {
            clase = "fila-amarilla";
            mensajesGlobales.push(`⚠️ ${row.nombre} está por agotarse (${row.cantidad} unidades).`);
          }

          html += `
            <tr class="${clase}">
              <td>${row.nombre}</td>
              <td>${row.cantidad}</td>
              <td>
                <svg class="barcode" jsbarcode-value="${row.codigo_barras}" jsbarcode-height="40"></svg>
              </td>
            </tr>
          `;
        });

        document.getElementById("cuerpo-tabla").innerHTML = html;

        document.querySelectorAll(".barcode").forEach(svg => {
          JsBarcode(svg, svg.getAttribute("jsbarcode-value"), {
            textMargin: 2,
            height: 40,
            background: "transparent",
            lineColor: "#000",
            margin: 0
          });
        });
      })
      .catch(() => {
        Swal.fire("Error", "No se pudo cargar la tabla (obtener_insumos.php)", "error");
      });
  }

  function mostrarAvisos(){
    if (mensajesGlobales.length > 0) {
      Swal.fire({
        title: "Avisos",
        html: mensajesGlobales.join("<br><br>"),
        icon: "warning",
        confirmButtonText: "Entendido"
      });
    } else {
      Swal.fire("Avisos", "No hay avisos en este momento ✅", "success");
    }
  }

  function mostrarTabla(){
    document.getElementById("tabla-inventario").style.display = "table";
    cargarTabla();
  }

  cargarTabla();
  </script>
</body>
</html>
