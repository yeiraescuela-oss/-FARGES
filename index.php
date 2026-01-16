<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario - Tabletas</title>
  <link rel="icon" type="image/x-icon" href="Images/icono.png">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
  <style>
    body {background-image: url('Images/fonpas.png'); margin:0; font-family:Arial; padding:40px;}
    .tit {text-align:center; font-size:40px; font-weight:bold; margin-bottom:20px;}
    #formulario {width:90%; margin:auto; background:#fff; padding:20px; border-radius:15px; display:flex; flex-wrap:wrap; gap:20px;}
    input {padding:12px; font-size:16px; border-radius:10px; border:2px solid #007bff;}
    button {padding:12px; font-size:16px; border-radius:10px; background:#0871fcff; border:none; color:#fff;}
    button:hover {transform:scale(1.07); background:#005fcc;}
    button:active {transform:scale(0.95);}
    table {width:90%; margin:20px auto; border-collapse:collapse; background:#fff; border-radius:10px;}
    th, td {padding:12px; border:1px solid #ccc; text-align:center;}
    th {background:#007bff; color:#fff;}
    .fila-roja {background-color:#f8d7da;}
    .fila-amarilla {background-color:#fff3cd;}
    .fila-verde {background-color:#d4edda;}
  </style>
</head>
<body>

  <div class="tit">INVENTARIO DE TABLETAS</div>

  <form id="formulario">
    <input type="text" id="codigoBarras" name="codigo_barras" placeholder="Código" required>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
    <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" required>
    <input type="month" id="caducidad" name="caducidad" required>

    <button type="submit">Agregar</button>
    <button type="button" onclick="window.location.href='info.html'">Regresar</button>
   <button type="button" onclick="window.location.href='grafica_pastillas.php'">ver grafica</button>
    <button type="button" onclick="mostrarAvisos()">🔔 Avisos</button>
  </form>

  <table id="tabla-inventario">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Cantidad</th>
        <th>Código Barras</th>
        <th>Caducidad</th>
      </tr>
    </thead>
    <tbody id="cuerpo-tabla"></tbody>
  </table>

  <script>
  let mensajesGlobales = [];

  // Enviar y guardar
  document.getElementById("formulario").addEventListener("submit", function(e){
    e.preventDefault();

    const fecha = document.getElementById("caducidad").value;

    const datos = new FormData();
    datos.append("nombre", document.getElementById("nombre").value.trim());
    datos.append("cantidad", document.getElementById("cantidad").value);
    datos.append("codigo_barras", document.getElementById("codigoBarras").value.trim());
    datos.append("caducidad", fecha); // YYYY-MM-DD

    fetch("guardar.php", { method: "POST", body: datos })
      .then(r => r.text())
      .then(r => {
        if (r.trim() === "OK") {
          Swal.fire("Guardado", "El registro fue agregado/sumado correctamente", "success");
          document.getElementById("formulario").reset();
          cargarTabla(false); // refrescar tabla SIN mostrar avisos
        } else {
          Swal.fire("Error", r, "error");
        }
      })
      .catch(() => Swal.fire("Error", "Fallo la petición al guardar", "error"));
  });

  // Cargar y pintar tabla
  function cargarTabla(){
    fetch("obtener.php")
      .then(res => res.json())
      .then(data => {
        let html = "";
        const hoy = new Date();
        mensajesGlobales = [];

        data.forEach(row => {
          let clase = "fila-verde";
          const fechaCad = row.caducidad;
          const fechaObj = fechaCad ? new Date(fechaCad + "T00:00:00") : null;
          let diff = (fechaObj instanceof Date && !isNaN(fechaObj))
            ? Math.floor((fechaObj - hoy) / (1000 * 60 * 60 * 24))
            : null;

          // Colores y avisos
          if (diff !== null) {
            if (diff <= 0) {
              clase = "fila-roja";
              mensajesGlobales.push(`❌ El producto <b>${row.nombre}</b> ya está caducado.`);
            } else if (diff <= 30) {
              clase = "fila-amarilla";
              mensajesGlobales.push(`⏳ El producto <b>${row.nombre}</b> está por caducar (faltan ${diff} días).`);
            }
          }

          const cant = Number(row.cantidad);
          if (cant <= 5) {
            clase = "fila-roja";
            mensajesGlobales.push(`❌ El producto <b>${row.nombre}</b> tiene stock crítico (${cant}).`);
          } else if (cant <= 21 && clase !== "fila-roja") {
            clase = "fila-amarilla";
            mensajesGlobales.push(`⚠️ El producto <b>${row.nombre}</b> está por agotarse (solo ${cant} unidades).`);
          }

          // Columnas por mes
          let mes = (fechaObj instanceof Date && !isNaN(fechaObj)) ? (fechaObj.getMonth() + 1) : null;
          const cadEneroJulio = (mes && mes >= 1 && mes <= 7) ? fechaCad : "-";
          const cadAgostoDiciembre = (mes && mes >= 8 && mes <= 12) ? fechaCad : "-";

          html += `
            <tr class="${clase}">
              <td>${row.nombre}</td>
              <td>${row.cantidad}</td>
              <td>
                <svg class="barcode" jsbarcode-value="${row.codigo_barras}" jsbarcode-height="40"></svg>
              </td>
              <td>${fechaCad}</td>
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
        Swal.fire("Error", "No se pudo cargar la tabla (obtener.php)", "error");
      });
  }

  // Mostrar avisos solo cuando se presione el botón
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

  // Extras
  function mostrarTabla(){
    document.getElementById("tabla-inventario").style.display = "table";
    cargarTabla(); // refrescar tabla
  }

  function mostrarGrafica(){
    Swal.fire("Gráfica", "Aquí se mostraría una gráfica con los datos del inventario.", "info");
    // Integrar Chart.js si quieres una gráfica real
  }

  // Cargar tabla al inicio (sin avisos)
  cargarTabla();
  </script>
</body>
</html>
