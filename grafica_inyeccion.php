<?php
$conexion = new mysqli("localhost", "root", "", "inventario");

// Consulta
$consulta = "SELECT Nombre, Cantidad, caducidad AS Caducidad FROM inyecciones";
$resultado = $conexion->query($consulta);

$nombres = [];
$cantidades = [];
$fechasCaducidad = [];

while ($fila = $resultado->fetch_assoc()) {
    $nombres[] = $fila['Nombre'];
    $cantidades[] = (int)$fila['Cantidad'];
    $fechasCaducidad[] = $fila['Caducidad'];
}

$conexion->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gráfica de Inyecciones</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-image: url('images/fonpas.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #000;
            min-height: 100vh;
            padding: 0;
        }

        input#busqueda {
            margin-bottom: 15px;
            padding: 10px;
            width: 300px;
            font-size: 14px;
            color: #000;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            font-weight: 400;
        }

        button#regresar {
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            background: #3d7aecff;
            cursor: pointer;
            color: #fff;
            border: none;
        }

        button#regresar:hover {
            transform: scale(1.07);
        }

        .chart-container {
            width: 85%;
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }
    </style>
</head>

<body>

<h1>Gráfica de Inyecciones</h1>

<button id="regresar" onclick="window.history.back()">Regresar</button>
<br><br>

<input type="text" id="busqueda" placeholder="Buscar medicamento..." onkeyup="filtrar()">

<div class="chart-container">
    <canvas id="graficaHorizontal"></canvas>
</div>

<script>
// Datos desde PHP
const nombres = <?php echo json_encode($nombres); ?>;
const cantidades = <?php echo json_encode($cantidades); ?>;

// Función para asignar colores según stock
function obtenerColor(stock) {
    if (stock <= 5) return 'rgba(255, 99, 132, 0.9)';    // rojo
    if (stock <= 20) return 'rgba(255, 206, 86, 0.9)';   // amarillo
    return 'rgba(0, 153, 76, 0.9)';                      // verde
}

const colores = cantidades.map(c => obtenerColor(c));

const ctx = document.getElementById('graficaHorizontal');

let grafica = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: nombres,
        datasets: [{
            data: cantidades,
            backgroundColor: colores,
            borderRadius: 12,
            borderSkipped: false
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        animation: {
            duration: 1200,
            easing: 'easeOutQuart'
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    color: '#000',
                    font: { size: 15, weight: 'bold' }
                }
            },
            y: {
                ticks: {
                    color: '#000',
                    font: { size: 15, weight: 'bold' }
                }
            }
        },
        plugins: {
            legend: {
                display: true,
                labels: {
                    color: '#000',              // texto negro normal
                    font: { size: 16, weight: 'bold' },
                    generateLabels: function() {
                        return [
                            {
                                text: ' Stock ≤ 5',
                                fillStyle: 'rgba(255, 99, 132, 0.9)'
                            },
                            {
                                text: ' Stock 6 - 20',
                                fillStyle: 'rgba(255, 206, 86, 0.9)'
                            },
                            {
                                text: ' Stock ≥ 21',
                                fillStyle: 'rgba(0, 153, 76, 0.9)'
                            }
                        ];
                    }
                }
            }
        }
    }
});

// Filtrado por búsqueda
function filtrar() {
    const filtro = document.getElementById('busqueda').value.toLowerCase();
    const nf = [];
    const cf = [];
    const colf = [];

    nombres.forEach((n, i) => {
        if (n.toLowerCase().includes(filtro)) {
            nf.push(n);
            cf.push(cantidades[i]);
            colf.push(obtenerColor(cantidades[i]));
        }
    });

    grafica.data.labels = nf;
    grafica.data.datasets[0].data = cf;
    grafica.data.datasets[0].backgroundColor = colf;
    grafica.update();
}
</script>

</body>
</html>

