<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Publishers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #f8f9fa;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-check {
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 10px;
        }
        .card-chart {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4">📊 Reporte de Superhéroes por Publisher</h2>

        <form id="publishersForm" class="mb-4">
            <div class="row">
                <?php foreach ($publishers as $p): ?>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="publishers[]" value="<?= $p['id'] ?>" id="pub<?= $p['id'] ?>">
                            <label class="form-check-label fw-bold" for="pub<?= $p['id'] ?>">
                                <?= esc($p['publisher_name']) ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary mt-3 px-4">Generar Gráficos</button>
            </div>
        </form>

        <div id="chartsContainer" class="row g-4"></div>
    </div>

    <script>
        document.getElementById('publishersForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch("<?= base_url('reportes/publishersData') ?>", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('chartsContainer');
                container.innerHTML = "";

                if (data.length === 0) {
                    container.innerHTML = `<div class="col-12 text-center text-muted">
                        <p>No seleccionaste ningún publisher 🙃</p>
                    </div>`;
                    return;
                }

                const colors = [
                    "rgba(54, 162, 235, 0.7)",
                    "rgba(255, 99, 132, 0.7)",
                    "rgba(255, 206, 86, 0.7)",
                    "rgba(75, 192, 192, 0.7)",
                    "rgba(153, 102, 255, 0.7)",
                    "rgba(255, 159, 64, 0.7)"
                ];

                data.forEach((item, index) => {
                    const col = document.createElement("div");
                    col.className = "col-md-6";

                    const card = document.createElement("div");
                    card.className = "card-chart";

                    const title = document.createElement("h5");
                    title.className = "text-center mb-3";
                    title.textContent = item.publisher;

                    const canvas = document.createElement("canvas");
                    canvas.id = "chart" + index;

                    card.appendChild(title);
                    card.appendChild(canvas);
                    col.appendChild(card);
                    container.appendChild(col);

                    new Chart(canvas, {
                        type: "bar",
                        data: {
                            labels: [item.publisher],
                            datasets: [{
                                label: "Superhéroes",
                                data: [item.count],
                                backgroundColor: colors[index % colors.length]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
