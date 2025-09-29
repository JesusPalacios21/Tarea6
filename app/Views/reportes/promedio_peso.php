<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Promedio de Peso por Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="p-4 bg-light">
    <div class="container">
        <h2 class="mb-4 text-center">📊 Promedio de Peso de Superhéroes por Publisher</h2>

        <!-- Formulario con publishers -->
        <form id="publishersForm" class="mb-4">
            <div class="row">
                <?php foreach ($publishers as $p): ?>
                    <div class="col-md-3 mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="publishers[]" value="<?= $p['id'] ?>" id="pub<?= $p['id'] ?>">
                            <label class="form-check-label" for="pub<?= $p['id'] ?>">
                                <?= esc($p['publisher_name']) ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Generar Gráfico</button>
        </form>

        <!-- Gráfico -->
        <div class="card p-4 shadow-sm">
            <canvas id="pesoChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('pesoChart').getContext('2d');
        let chart;

        document.getElementById('publishersForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch("<?= base_url('reportes/promedioPesoPublishers') ?>", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (chart) chart.destroy();

                chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.map(item => item.publisher_name),
                        datasets: [{
                            label: "Promedio de Peso (kg)",
                            data: data.map(item => parseFloat(item.promedio_peso)),
                            borderColor: "rgba(75, 192, 192, 1)",
                            backgroundColor: "rgba(75, 192, 192, 0.2)",
                            fill: true,
                            tension: 0.3,
                            borderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: "Promedio Peso (kg)" }
                            },
                            x: {
                                title: { display: true, text: "Publishers seleccionados" }
                            }
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
